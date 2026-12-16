<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyCodeRequest extends FormRequest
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
            /**
             * email address or phone number
             *
             * @var string
             *
             * @example test@example.com
             */
            'contact' => [
                'required',
                Rule::anyOf([
                    'email',
                    'regex:/^\+7\d{10}$/',
                ]),
            ],
            /**
             * code, sent to the user.
             *
             * lenght: 4
             *
             * @var string
             *
             * @example 1234
             */
            'code' => ['required', 'size:4', 'string'],
        ];
    }
}
