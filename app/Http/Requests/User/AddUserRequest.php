<?php

namespace App\Http\Requests\User;

use App\Enum\RolesEnum;
use Illuminate\Foundation\Http\FormRequest;

class AddUserRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:12',
            'password' => 'required|string|min:6',
            'profile_photo' => 'nullable|image|max:2048',
            'role' => 'required|in:' . implode(',', RolesEnum::values()),
        ];
    }
}
