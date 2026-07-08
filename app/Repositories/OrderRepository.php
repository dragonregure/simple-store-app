<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Order;
use App\Models\Product;
use App\Models\SaleSchedule;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderRepository implements OrderRepositoryInterface
{
    /**
     * @return LengthAwarePaginator<int, Order>
     */
    public function paginateForUser(User $user, int $limit): LengthAwarePaginator
    {
        return Order::query()
            ->whereBelongsTo($user)
            ->orderByDesc('id')
            ->paginate($limit);
    }

    public function findForUser(User $user, int $id): Order
    {
        return Order::query()
            ->whereBelongsTo($user)
            ->with('products')
            ->findOrFail($id);
    }

    /**
     * @param  array{idempotency_key: string, products: list<array{product_id: int, quantity: int}>}  $data
     */
    public function createForUser(User $user, array $data): Order
    {
        // Check if an order with the same idempotency key already exists for the user
        $existingOrder = Order::query()
            ->where('idempotency_key', $data['idempotency_key'])
            ->whereBelongsTo($user)
            ->with('products')
            ->first();

        if ($existingOrder instanceof Order) {
            return $existingOrder;
        }

        try {
            // Start a database transaction to ensure atomicity
            return DB::transaction(function () use ($user, $data): Order {
                // Create a new order with the provided idempotency key and associate it with the user
                $order = new Order([
                    'idempotency_key' => $data['idempotency_key'],
                ]);
                $order->forceFill([
                    'order_number' => $this->generateOrderNumber(),
                    'user_id' => $user->id,
                    'total' => 0,
                ])->save();

                // Create a collection of products keyed by product_id and sorted by product_id
                $itemsByProductId = collect($data['products'])
                    ->keyBy('product_id')
                    ->sortKeys();

                $orderCreatedAt = $order->created_at ?? now();

                // Fetch and pessimistically lock the products for update
                $products = Product::query()
                    ->whereIn('id', $itemsByProductId->keys()->all())
                    ->with([
                        'saleSchedules' => function (BelongsToMany $query) use ($orderCreatedAt): void {
                            $query
                                ->where('sale_schedules.start_at', '<=', $orderCreatedAt)
                                ->where('sale_schedules.end_at', '>=', $orderCreatedAt)
                                ->orderByDesc('sale_schedules.updated_at')
                                ->orderByDesc('sale_schedules.id');
                        },
                    ])
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                $pivotRows = [];

                // Iterate through the items and validate stock availability, calculate total, and prepare pivot rows
                foreach ($itemsByProductId as $productId => $item) {
                    $product = $products->get($productId);

                    if (! $product instanceof Product) {
                        throw ValidationException::withMessages([
                            'products' => ['One or more selected products are not available.'],
                        ]);
                    }

                    $quantity = (int) $item['quantity'];

                    // Prevent negative quantity
                    if ($product->quantity < $quantity) {
                        throw ValidationException::withMessages([
                            'products' => ['Insufficient stock for product '.$product->id.'.'],
                        ]);
                    }

                    // Apply sale schedule discount if applicable and calculate the total price for the order
                    $appliedPrice = $this->appliedPriceFor($product);
                    $total += $appliedPrice * $quantity;
                    $pivotRows[(int) $product->id] = [
                        'applied_price' => $appliedPrice,
                        'quantity' => $quantity,
                    ];

                    /**
                     * Update the product's quantity to reflect the stock reduction before releasing the lock.
                     * This ensures that the stock is accurately tracked and prevents overselling.
                     */
                    $product->forceFill([
                        'quantity' => $product->quantity - $quantity,
                    ])->save();
                }

                // Attach the products to the order with the calculated pivot data and update the order's total.
                $order->products()->attach($pivotRows);
                $order->forceFill(['total' => $total])->save();

                return $order->load('products');
            }, 5);
        } catch (QueryException $exception) {
            // Handles several scenarios where a unique constraint violation occurs, such as when the idempotency key is already taken.
            $order = Order::query()
                ->where('idempotency_key', $data['idempotency_key'])
                ->whereBelongsTo($user)
                ->with('products')
                ->first();

            if ($order instanceof Order) {
                return $order;
            }

            if (Order::query()->where('idempotency_key', $data['idempotency_key'])->exists()) {
                throw ValidationException::withMessages([
                    'idempotency_key' => ['The idempotency key has already been taken.'],
                ]);
            }

            throw $exception;
        }
    }

    /**
     * Keeps generating a new order number until a unique one is found.
     * @return string
     */
    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (Order::query()->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    /**
     * Calculates the applied price for a product based on any active sale schedule.
     * @param  Product  $product
     * @return int
     */
    private function appliedPriceFor(Product $product): int
    {
        $saleSchedule = $product->saleSchedules->first();

        if (! $saleSchedule instanceof SaleSchedule) {
            return (int) $product->price;
        }

        return intdiv((int) $product->price * (100 - (int) $saleSchedule->discount_in_percent), 100);
    }
}
