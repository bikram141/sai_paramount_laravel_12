<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxPerPage = (int) config('products.max_per_page', 100);

        return [
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|in:0,1',
            'page' => 'nullable|integer|min:1',
            'per_page' => "nullable|integer|min:1|max:{$maxPerPage}",
        ];
    }
}
