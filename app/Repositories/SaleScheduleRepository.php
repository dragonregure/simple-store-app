<?php

namespace App\Repositories;

use App\Contracts\Repositories\SaleScheduleRepositoryInterface;
use App\Models\SaleSchedule;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class SaleScheduleRepository implements SaleScheduleRepositoryInterface
{
    /**
     * @return LengthAwarePaginator<int, SaleSchedule>
     */
    public function paginate(int $limit): LengthAwarePaginator
    {
        // Use flexible eager loading to include product summaries when fetching sale schedules.
        return SaleSchedule::query()
            ->with(['products' => $this->productSummaryLoader(...)])
            ->orderByDesc('id')
            ->paginate($limit);
    }

    public function find(int $id): SaleSchedule
    {
        return SaleSchedule::query()
            ->with(['products' => $this->productSummaryLoader(...)])
            ->findOrFail($id);
    }

    /**
     * @param  array{sale_schedule_name?: string|null, discount_in_percent: int, start_at: string, end_at: string, products: list<int>}  $data
     */
    public function create(array $data): SaleSchedule
    {
        return DB::transaction(function () use ($data): SaleSchedule {
            $now = now();

            $saleSchedule = new SaleSchedule([
                'sale_schedule_name' => $data['sale_schedule_name'] ?? null,
                'discount_in_percent' => $data['discount_in_percent'],
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'],
            ]);
            $saleSchedule->forceFill([
                'created_at' => $now,
                'updated_at' => $now,
            ])->save();

            $saleSchedule->products()->sync($data['products']);

            return $saleSchedule->load(['products' => $this->productSummaryLoader(...)]);
        });
    }

    /**
     * @param  BelongsToMany<\App\Models\Product, SaleSchedule>  $query
     */
    private function productSummaryLoader(BelongsToMany $query): void
    {
        $query->select('products.id', 'products.product_name');
    }
}
