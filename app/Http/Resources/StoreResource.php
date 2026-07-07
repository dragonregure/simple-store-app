<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    /**
     * @return array{id: int, user_id: int, store_name: string, created_at: ?string, updated_at: ?string}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->resource->getKey(),
            'user_id' => (int) $this->resource->user_id,
            'store_name' => $this->resource->store_name,
            'created_at' => $this->resource->created_at?->toJSON(),
            'updated_at' => $this->resource->updated_at?->toJSON(),
        ];
    }
}
