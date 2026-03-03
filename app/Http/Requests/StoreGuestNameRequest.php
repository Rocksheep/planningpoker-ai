<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuestNameRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'display_name' => ['required', 'string', 'min:2', 'max:60', 'regex:/^[A-Za-z0-9 .\'-]+$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'display_name.required' => 'Please enter your display name to join.',
            'display_name.min' => 'Your display name must be at least 2 characters.',
            'display_name.max' => 'Your display name may not be greater than 60 characters.',
            'display_name.regex' => 'Your display name may only contain letters, numbers, spaces, apostrophes, hyphens, and periods.',
        ];
    }
}
