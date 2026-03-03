<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreJoinCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'join_code' => ['required', 'string', 'size:6', 'alpha_num', 'exists:poker_sessions,join_code'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'join_code' => Str::upper($this->string('join_code')->value()),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'join_code.required' => 'Please enter a session code.',
            'join_code.size' => 'Session codes must be 6 characters.',
            'join_code.alpha_num' => 'Session code format is invalid.',
            'join_code.exists' => 'We could not find a session with that code.',
        ];
    }
}
