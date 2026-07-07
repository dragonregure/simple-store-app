<?php

namespace App\Contracts\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    /**
     * @param  array{product_name?: string|null, product_code?: string|null}  $filters
     * @param  int  $limit
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginate(array $filters, int $limit): LengthAwarePaginator;

    /**
     * @param  int  $id
     * @return Product
     */
    public function find(int $id): Product;

    /**
     * @param  array<string, mixed>  $data
     * @return Product
     */
    public function create(array $data): Product;

    /**
     * @param  Product  $product
     * @param  array<string, mixed>  $data
     * @return Product
     */
    public function update(Product $product, array $data): Product;

    /**
     * @param  Product  $product
     * @return void
     */
    public function delete(Product $product): void;
}
