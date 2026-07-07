<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Order
 */
class OrderResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     idempotency_key: string,
     *     order_number: string,
     *     user_id: int,
     *     total: int,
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
            'idempotency_key' => $this->idempotency_key,
            'order_number' => $this->order_number,
            'user_id' => (int) $this->user_id,
            'total' => (int) $this->total,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
            'products' => $this->whenLoaded(
                'products',
                fn () => OrderProductResource::collection($this->products),
            ),
        ];
    }
}
