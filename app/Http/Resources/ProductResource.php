<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     product_code: string,
     *     product_name: string,
     *     status: int,
     *     quantity: int,
     *     price: int,
     *     created_at: string|null,
     *     updated_at: string|null,
     *     deleted_at: string|null
     * }
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'product_code' => $this->product_code,
            'product_name' => $this->product_name,
            'status' => (int) $this->status,
            'quantity' => (int) $this->quantity,
            'price' => (int) $this->price,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
