<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Http\Requests\ListOrdersRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
    ) {
    }

    public function index(ListOrdersRequest $request): AnonymousResourceCollection
    {
        $orders = $this->orders->paginateForUser(
            $this->user($request->user()),
            $request->limit(),
        );

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orders->createForUser(
            $this->user($request->user()),
            $request->validated(),
        );

        return (new OrderResource($order))
            ->response()
            ->setStatusCode($order->wasRecentlyCreated ? Response::HTTP_CREATED : Response::HTTP_OK);
    }

    public function show(Request $request, int $id): OrderResource
    {
        return new OrderResource(
            $this->orders->findForUser($this->user($request->user()), $id),
        );
    }

    private function user(?Authenticatable $user): User
    {
        abort_unless($user instanceof User, Response::HTTP_UNAUTHORIZED, 'Unauthenticated.');

        return $user;
    }
}
