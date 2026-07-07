<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class OrderProductResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     product_code: string,
     *     product_name: string,
     *     applied_price: int,
     *     quantity: int
     * }
     */
    public function toArray(Request $request): array
    {
        $pivot = $this->resource->getRelationValue('pivot');

        return [
            'id' => (int) $this->id,
            'product_code' => $this->product_code,
            'product_name' => $this->product_name,
            'applied_price' => (int) data_get($pivot, 'applied_price'),
            'quantity' => (int) data_get($pivot, 'quantity'),
        ];
    }
}
