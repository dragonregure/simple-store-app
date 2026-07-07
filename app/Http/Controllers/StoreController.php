<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIndexRequest;
use App\Http\Resources\StoreResource;
use App\Models\User;
use App\Repositories\Contracts\StoreRepositoryContract;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class StoreController extends Controller
{
    /**
     * Dependency injection of the StoreRepositoryContract to handle store data operations.
     */
    public function __construct(
        private readonly StoreRepositoryContract $stores,
    ) {
    }

    public function index(StoreIndexRequest $request): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = $request->user();

        /**
         * Use named arguments for clarity and to avoid potential issues with parameter order.
         * This approach enhances code readability and maintainability.
         */
        $stores = $this->stores->paginateForUser(
            user: $user,
            page: $request->page(),
            limit: $request->limit(),
        );

        return StoreResource::collection($stores);
    }

    public function show(Request $request, int $id): StoreResource
    {
        /** @var User $user */
        $user = $request->user();

        $store = $this->stores->findForUser($user, $id);

        if ($store === null) {
            abort(Response::HTTP_NOT_FOUND, 'Store not found.');
        }

        return new StoreResource($store);
    }
}
