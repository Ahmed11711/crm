<?php

namespace App\Http\Requests\Admin\User;

use App\Http\Requests\BaseRequest\BaseRequest;

class UserUpdateRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|max:255|unique:users,email,'.$this->route('user').',id',
            'phone' => 'sometimes|nullable|string|max:255|unique:users,phone,'.$this->route('user').',id',
            'password' => 'sometimes|nullable|string|max:255',
            'avatar' => 'sometimes|nullable|file|image|max:2048',
            'role' => 'sometimes|required|in:ADMIN,SALES',
            'status' => 'sometimes|required|in:ACTIVE,INACTIVE',
            'social_id' => 'sometimes|nullable|',
            'social_type' => 'sometimes|nullable|string|max:255',
            'email_verified_at' => 'sometimes|nullable|date',
            'remember_token' => 'sometimes|nullable|string|max:100',
            'last_seen_at' => 'sometimes|nullable|date',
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
