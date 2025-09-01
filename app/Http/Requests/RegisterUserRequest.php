<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // cualquier usuario puede registrarse
    }

    public function rules(): array
    {
        return [
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email|max:255',
            'password'      => 'required|string|confirmed|min:5',
            'phone'         => 'nullable|string|max:20',
            'profile_url'   => 'nullable|url|max:255',
            'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}