<?php

namespace App\Http\Requests\User;

use App\Enum\RolesEnum;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'phone' => 'nullable|string|max:12',
            'password' => 'nullable|string|min:6',
            'profile_photo' => 'nullable|image|max:2048',
            'role' => 'sometimes|required|in:' . implode(',', RolesEnum::values()),
        ];
    }
}
