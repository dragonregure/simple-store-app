<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthTokenResource extends JsonResource
{
    /**
     * @return array{token_type: string, access_token: string, user: array{id: int, name: string, email: string}}
     */
    public function toArray(Request $request): array
    {
        $user = $this->resource['user'];

        return [
            'token_type' => 'Bearer',
            'access_token' => $this->resource['access_token'],
            'user' => [
                'id' => (int) $user->getKey(),
                'name' => $user->name,
                'email' => $user->email,
            ],
        ];
    }
}
