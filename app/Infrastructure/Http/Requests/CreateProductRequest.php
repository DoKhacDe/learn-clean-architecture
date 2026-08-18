<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CreateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'price_amount' => ['required', 'integer', 'min:0'],
            'currency' => ['sometimes', 'string', 'size:3', 'uppercase'],
        ];
    }
}
