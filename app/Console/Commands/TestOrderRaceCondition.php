<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\Console\Command\Command as CommandStatus;

class TestOrderRaceCondition extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api:test-order-race
        {--url= : Base API host. Defaults to APP_URL. Example: http://localhost:8000 or http://nginx if using docker}
        {--requests=20 : Number of concurrent order requests to send}
        {--concurrency=0 : Max concurrent HTTP requests. Defaults to all requests at once}
        {--stock=5 : Starting stock for each generated product}
        {--quantity=1 : Quantity ordered for each product per request}
        {--products=2 : Number of products included in each order}
        {--timeout=15 : HTTP timeout in seconds}
        {--keep-data : Keep generated race-test records after the run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Stress the order creation API with concurrent requests to verify stock locking and deadlock handling.';

    public function handle(): int
    {
        $requests = $this->positiveIntOption('requests');
        $concurrency = max(0, (int) $this->option('concurrency'));
        $stock = $this->positiveIntOption('stock');
        $quantity = $this->positiveIntOption('quantity');
        $productCount = min(10, $this->positiveIntOption('products'));
        $timeout = $this->positiveIntOption('timeout');
        $baseUrl = $this->baseUrl();
        $runId = Str::lower(Str::random(10));
        $idempotencyPrefix = 'race-'.$runId.'-';

        if ($quantity > $stock) {
            $this->error('The --quantity option must be less than or equal to --stock.');

            return CommandStatus::FAILURE;
        }

        // Generate fixtures data for the test run, including a user, API token, and products with specified stock levels.
        [$user, $plainToken, $products] = $this->createFixtures($runId, $stock, $productCount);

        $this->info('Running concurrent order API race test...');
        $this->line('URL: '.$baseUrl.'/api/orders');
        $this->line('Requests: '.$requests);
        $this->line('Concurrency: '.($concurrency === 0 ? $requests : $concurrency));
        $this->line('Products per order: '.$productCount);
        $this->line('Stock per product: '.$stock);
        $this->line('Quantity per product per order: '.$quantity);

        try {
            // Send concurrent order requests
            $responses = $this->sendConcurrentOrders(
                baseUrl: $baseUrl,
                plainToken: $plainToken,
                products: $products,
                idempotencyPrefix: $idempotencyPrefix,
                requests: $requests,
                concurrency: $concurrency,
                quantity: $quantity,
                timeout: $timeout,
            );

            // Generate report
            return $this->reportResults(
                responses: $responses,
                products: $products,
                idempotencyPrefix: $idempotencyPrefix,
                requests: $requests,
                stock: $stock,
                quantity: $quantity,
            );
        } finally {
            // Clean up data if the --keep-data is not set
            if (! $this->option('keep-data')) {
                $this->cleanup($user, $products, $idempotencyPrefix);
            }
        }
    }

    /**
     * @return array{User, string, list<Product>}
     */
    private function createFixtures(string $runId, int $stock, int $productCount): array
    {
        // Create user and token
        $user = User::query()->create([
            'name' => 'Race Test User '.$runId,
            'email' => 'race-'.$runId.'@example.test',
            'password' => Str::password(),
        ]);

        $plainToken = 'race-token-'.$runId.'-'.Str::random(24);
        $user->apiTokens()->create([
            'token' => hash('sha256', $plainToken),
        ]);

        $products = [];

        // Create products with specified stock levels for the test run
        for ($index = 1; $index <= $productCount; $index++) {
            $products[] = Product::query()->create([
                'product_code' => strtoupper('RACE-'.$runId.'-'.$index),
                'product_name' => 'Race Test Product '.$runId.' #'.$index,
                'status' => 1,
                'quantity' => $stock,
                'price' => 10000 * $index,
            ]);
        }

        return [$user, $plainToken, $products];
    }

    /**
     * @param  list<Product>  $products
     * @return array<array-key, Response|\Throwable>
     */
    private function sendConcurrentOrders(
        string $baseUrl,
        string $plainToken,
        array $products,
        string $idempotencyPrefix,
        int $requests,
        int $concurrency,
        int $quantity,
        int $timeout,
    ): array {
        $url = $baseUrl.'/api/orders';

        // Use Laravel's HTTP client pool to send concurrent requests to the order creation API endpoint.
        return Http::pool(function (Pool $pool) use (
            $url,
            $plainToken,
            $products,
            $idempotencyPrefix,
            $requests,
            $quantity,
            $timeout,
        ): array {
            $pendingRequests = [];

            for ($index = 1; $index <= $requests; $index++) {
                $pendingRequests[] = $pool
                    ->as('request-'.$index)
                    ->acceptJson()
                    ->timeout($timeout)
                    ->withToken($plainToken)
                    ->post($url, [
                        'idempotency_key' => $idempotencyPrefix.$index,
                        'products' => array_map(
                            fn (Product $product): array => [
                                'product_id' => $product->id,
                                'quantity' => $quantity,
                            ],
                            $products,
                        ),
                    ]);
            }

            return $pendingRequests;
        }, $concurrency);
    }

    /**
     * @param  array<array-key, Response|\Throwable>  $responses
     * @param  list<Product>  $products
     */
    private function reportResults(
        array $responses,
        array $products,
        string $idempotencyPrefix,
        int $requests,
        int $stock,
        int $quantity,
    ): int {
        $statusCounts = [];
        $connectionErrors = 0;
        $unexpectedErrors = [];

        foreach ($responses as $key => $response) {
            if ($response instanceof ConnectionException) {
                $connectionErrors++;
                $unexpectedErrors[] = $key.': '.$response->getMessage();

                continue;
            }

            if ($response instanceof \Throwable) {
                $unexpectedErrors[] = $key.': '.$response->getMessage();

                continue;
            }

            $statusCounts[$response->status()] = ($statusCounts[$response->status()] ?? 0) + 1;
        }

        ksort($statusCounts);

        $orders = Order::query()
            ->where('idempotency_key', 'like', $idempotencyPrefix.'%')
            ->get();
        $createdOrders = $orders->count();
        $expectedCreatedOrders = min($requests, intdiv($stock, $quantity));
        $expectedRemainingStock = $stock - ($expectedCreatedOrders * $quantity);
        $serverErrors = collect($statusCounts)
            ->filter(fn (int $count, int $status): bool => $status >= 500)
            ->sum();

        $this->newLine();
        $this->table(
            ['Metric', 'Value'],
            [
                ['HTTP status counts', json_encode($statusCounts, JSON_THROW_ON_ERROR)],
                ['Connection errors', (string) $connectionErrors],
                ['Created orders', $createdOrders.' / expected '.$expectedCreatedOrders],
                ['Server/deadlock errors', (string) $serverErrors],
            ],
        );

        $stockRows = [];
        $stockIsConsistent = true;

        foreach ($products as $product) {
            $freshProduct = Product::query()->findOrFail($product->id);
            $stockRows[] = [
                $freshProduct->product_code,
                (string) $freshProduct->quantity,
                (string) $expectedRemainingStock,
            ];

            if ($freshProduct->quantity !== $expectedRemainingStock) {
                $stockIsConsistent = false;
            }
        }

        $this->table(['Product', 'Final stock', 'Expected stock'], $stockRows);

        if ($unexpectedErrors !== []) {
            $this->warn('Unexpected client errors:');

            foreach (array_slice($unexpectedErrors, 0, 5) as $message) {
                $this->line('- '.$message);
            }
        }

        $passed = $connectionErrors === 0
            && $serverErrors === 0
            && $createdOrders === $expectedCreatedOrders
            && $stockIsConsistent;

        if (! $passed) {
            $this->error('Race condition test failed.');

            return CommandStatus::FAILURE;
        }

        $this->info('Race condition test passed.');

        return CommandStatus::SUCCESS;
    }

    /**
     * @param  list<Product>  $products
     */
    private function cleanup(User $user, array $products, string $idempotencyPrefix): void
    {
        $orderIds = Order::query()
            ->where('idempotency_key', 'like', $idempotencyPrefix.'%')
            ->pluck('id');

        DB::table('order_products')
            ->whereIn('order_id', $orderIds)
            ->delete();

        Order::query()
            ->whereIn('id', $orderIds)
            ->forceDelete();

        foreach ($products as $product) {
            $product->forceDelete();
        }

        $user->delete();
    }

    private function baseUrl(): string
    {
        $configuredUrl = $this->option('url');
        $baseUrl = is_string($configuredUrl) && $configuredUrl !== ''
            ? $configuredUrl
            : (string) config('app.url');

        return rtrim($baseUrl, '/');
    }

    private function positiveIntOption(string $name): int
    {
        $value = (int) $this->option($name);

        return max(1, $value);
    }
}
