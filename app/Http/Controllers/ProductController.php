<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Http\Requests\ListProductsRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {
    }

    public function index(ListProductsRequest $request): AnonymousResourceCollection
    {
        $products = $this->products->paginate(
            $request->filters(),
            $request->limit(),
        );

        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->products->create($request->validated());

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $id): ProductResource
    {
        return new ProductResource($this->products->find($id));
    }

    public function update(UpdateProductRequest $request, int $id): ProductResource
    {
        $product = $this->products->find($id);

        return new ProductResource(
            $this->products->update($product, $request->validated()),
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $product = $this->products->find($id);

        $this->products->delete($product);

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
