<?php

namespace App\Http\Requests\Admin\User;

use App\Http\Requests\BaseRequest\BaseRequest;

class UserStoreRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email',
            'phone' => 'nullable|string|max:255|unique:users,phone',
            'password' => 'nullable|string|max:255',
            'avatar' => 'nullable|file|image|max:2048',
            'role' => 'required|in:ADMIN,SALES',
            'status' => 'required|in:ACTIVE,INACTIVE',
            'social_id' => 'nullable|',
            'social_type' => 'nullable|string|max:255',
            'email_verified_at' => 'nullable|date',
            'remember_token' => 'nullable|string|max:100',
            'last_seen_at' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'email.required' => 'The email field is required.',
            'email.max' => 'The email may not be greater than 255 characters.',
            'email.unique' => 'This email has already been taken.',
            'phone.max' => 'The phone may not be greater than 255 characters.',
            'phone.unique' => 'This phone has already been taken.',
            'password.max' => 'The password may not be greater than 255 characters.',
            'avatar.image' => 'The avatar must be a valid image file.',
            'avatar.max' => 'The avatar may not be greater than 2048 KB.',
            'role.required' => 'The role field is required.',
            'status.required' => 'The status field is required.',
            'social_type.max' => 'The social type may not be greater than 255 characters.',
            'email_verified_at.date' => 'The email verified at is not a valid date.',
            'remember_token.max' => 'The remember token may not be greater than 100 characters.',
            'last_seen_at.date' => 'The last seen at is not a valid date.',
        ];
    }
}
