<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListSaleSchedulesRequest extends FormRequest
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
            'page' => ['sometimes', 'integer', 'min:1'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function limit(): int
    {
        $data = $this->validated();

        return (int) ($data['limit'] ?? 15);
    }
}
