<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ProductSort;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ProductIndexRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'q' => 'sometimes|string|max:255',
            'price_from' => 'sometimes|numeric|min:0',
            'price_to' => 'sometimes|numeric|min:0|gte:price_from',
            'category_id' => 'sometimes|integer|min:1|exists:categories,id',
            'in_stock' => 'sometimes|boolean',
            'rating_from' => 'sometimes|numeric|between:0,5',
            'sort' => ['sometimes', new Enum(ProductSort::class)],
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ];
    }

    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if (!$this->has('in_stock')) {
            return;
        }

        $inStock = filter_var($this->query('in_stock'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        $this->merge([
            'in_stock' => $inStock,
        ]);
    }
}
