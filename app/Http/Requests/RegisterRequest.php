<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'name' => 'required|min:3|max:255',

            'email' => 'required|email|unique:users,email',

            'role' => 'required|in:student,teacher,admin',

            'password' => 'required|min:8|confirmed',
        ];
    }
}