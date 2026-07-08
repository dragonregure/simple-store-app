<?php

namespace App\Http\Resources;

use App\Models\SaleSchedule;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SaleSchedule
 */
class SaleScheduleResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     sale_schedule_name: string|null,
     *     discount_in_percent: int,
     *     start_at: string|null,
     *     end_at: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     *     deleted_at: string|null,
     *     products?: mixed
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'sale_schedule_name' => $this->sale_schedule_name,
            'discount_in_percent' => (int) $this->discount_in_percent,
            'start_at' => $this->toIsoString($this->start_at),
            'end_at' => $this->toIsoString($this->end_at),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
            'products' => $this->whenLoaded(
                'products',
                fn () => SaleScheduleProductResource::collection($this->products),
            ),
        ];
    }

    private function toIsoString(mixed $value): ?string
    {
        if ($value instanceof CarbonInterface) {
            return $value->toISOString();
        }

        return is_string($value) ? $value : null;
    }
}
