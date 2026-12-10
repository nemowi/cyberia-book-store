<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
            'first_name' => ['required', 'string', 'max:100', 'min:3'],
            'last_name' => ['required', 'string', 'max:100', 'min:3'],

            'phone_number' => [
                'required_without:email', 
                'regex:/^\+7\d{10}$/', 
                'string', 
                'nullable',
                Rule::unique('users', 'phone_number')->ignore($this->user()),
            ],
            
            'email' => [
                'required_without:phone_number', 
                'email', 
                'nullable',
                Rule::unique('users', 'email')->ignore($this->user()),
            ],
        ];
    }
}
