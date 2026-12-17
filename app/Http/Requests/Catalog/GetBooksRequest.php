<?php

namespace App\Http\Requests\Catalog;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetBooksRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sort' => [
                'sometimes',
                'string',
                Rule::in([
                    'created_at',
                    '-created_at',
                    'price',
                    '-price',
                    'year',
                    '-year',
                ]),
            ],
            'author_id' => [
                'sometimes',
                'integer',
                'exists:authors,id',
            ],
            'genre_id' => [
                'sometimes',
                'integer',
                'exists:genres,id',
            ],
            'year_from' => [
                'sometimes',
                'integer',
            ],
            'year_to' => [
                'sometimes',
                'integer',
            ],
            'price_from' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'price_to' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
        ];
    }
}
