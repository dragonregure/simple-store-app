<?php

namespace App\Repositories;

use App\Models\Store;
use App\Models\User;
use App\Repositories\Contracts\StoreRepositoryContract;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Implementation of the StoreRepositoryContract to handle store data operations.
 */
class StoreRepository implements StoreRepositoryContract
{
    public function paginateForUser(User $user, int $page, int $limit): LengthAwarePaginator
    {
        return $user->stores()
            ->latest()
            ->paginate(
                perPage: $limit,
                page: $page,
            );
    }

    public function findForUser(User $user, int $id): ?Store
    {
        return $user->stores()->whereKey($id)->first();
    }
}
