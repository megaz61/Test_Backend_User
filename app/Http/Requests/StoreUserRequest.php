<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'name wajib diisi',
            'email.email' => 'email tidak valid',
            'email.unique' => 'email sudah terdaftar',
        ];
    }
}
