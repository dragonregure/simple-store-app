<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\SaleScheduleRepositoryInterface;
use App\Http\Requests\ListSaleSchedulesRequest;
use App\Http\Requests\StoreSaleScheduleRequest;
use App\Http\Resources\SaleScheduleResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class SaleScheduleController extends Controller
{
    public function __construct(
        private readonly SaleScheduleRepositoryInterface $saleSchedules,
    ) {
    }

    public function index(ListSaleSchedulesRequest $request): AnonymousResourceCollection
    {
        return SaleScheduleResource::collection(
            $this->saleSchedules->paginate($request->limit()),
        );
    }

    public function store(StoreSaleScheduleRequest $request): JsonResponse
    {
        $saleSchedule = $this->saleSchedules->create($request->validated());

        return (new SaleScheduleResource($saleSchedule))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $id): SaleScheduleResource
    {
        return new SaleScheduleResource($this->saleSchedules->find($id));
    }
}
