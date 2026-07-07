<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'product_name' => ['nullable', 'string', 'max:255'],
            'product_code' => ['nullable', 'string', 'max:50'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * @return array{product_name?: string|null, product_code?: string|null}
     */
    public function filters(): array
    {
        $data = $this->validated();

        return [
            'product_name' => $data['product_name'] ?? null,
            'product_code' => $data['product_code'] ?? null,
        ];
    }

    public function limit(): int
    {
        $data = $this->validated();

        return (int) ($data['limit'] ?? 15);
    }
}
