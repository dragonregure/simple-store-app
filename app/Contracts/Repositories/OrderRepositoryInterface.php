<?php

namespace App\Contracts\Repositories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    /**
     * @param  User  $user
     * @param  int  $limit
     * @return LengthAwarePaginator<int, Order>
     */
    public function paginateForUser(User $user, int $limit): LengthAwarePaginator;

    /**
     * @param  User  $user
     * @param  int  $id
     * @return Order
     */
    public function findForUser(User $user, int $id): Order;

    /**
     * @param  User  $user
     * @param  array{idempotency_key: string, products: list<array{product_id: int, quantity: int}>}  $data
     * @return Order
     */
    public function createForUser(User $user, array $data): Order;
}
