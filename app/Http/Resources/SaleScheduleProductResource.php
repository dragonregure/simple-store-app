<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class SaleScheduleProductResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     product_name: string
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'product_name' => $this->product_name,
        ];
    }
}
