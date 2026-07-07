<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    /**
     * @param  array{product_name?: string|null, product_code?: string|null}  $filters
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginate(array $filters, int $limit): LengthAwarePaginator
    {
        $query = Product::query();

        $productName = $filters['product_name'] ?? null;
        if (is_string($productName) && $productName !== '') {
            $query->where('product_name', 'like', '%'.$productName.'%');
        }

        $productCode = $filters['product_code'] ?? null;
        if (is_string($productCode) && $productCode !== '') {
            $query->where('product_code', 'like', '%'.$productCode.'%');
        }

        return $query
            ->orderByDesc('id')
            ->paginate($limit);
    }

    public function find(int $id): Product
    {
        return Product::query()->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Product
    {
        return Product::query()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Product $product, array $data): Product
    {
        $product->fill($data);
        $product->save();

        return $product->refresh();
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}
