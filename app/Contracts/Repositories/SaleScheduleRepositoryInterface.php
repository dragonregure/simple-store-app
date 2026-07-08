<?php

namespace App\Contracts\Repositories;

use App\Models\SaleSchedule;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SaleScheduleRepositoryInterface
{
    /**
     * @param  int  $limit
     * @return LengthAwarePaginator<int, SaleSchedule>
     */
    public function paginate(int $limit): LengthAwarePaginator;

    /**
     * @param  int  $id
     * @return SaleSchedule
     */
    public function find(int $id): SaleSchedule;

    /**
     * @param  array{sale_schedule_name?: string|null, discount_in_percent: int, start_at: string, end_at: string, products: list<int>}  $data
     * @return SaleSchedule
     */
    public function create(array $data): SaleSchedule;
}
