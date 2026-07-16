<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UserProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        
        return Auth::check() && $user?->isAdmin();
    }

    public function rules(): array
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . ($user?->id ?? 'NULL')],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'profile_type' => ['required', 'in:admin,editor'],
        ];
    }
}
