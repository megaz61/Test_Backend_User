<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'name' => ['sometimes', 'string', 'max:100'],
            'email' => ['sometimes', 'email', "unique:users,email,{$id}"],
        ];
    }
    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            if (!$this->has('name') && !$this->has('email')) {
                $v->errors()->add('payload', 'Minimal isi salah satu: name/email');
            }
        });
    }
}
