<?php

namespace App\Repositories\Contracts;

use App\Models\Store;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * This interface defines the contract for the StoreRepository, which is responsible for handling store data operations.
 */
interface StoreRepositoryContract
{
    public function paginateForUser(User $user, int $page, int $limit): LengthAwarePaginator;

    public function findForUser(User $user, int $id): ?Store;
}
