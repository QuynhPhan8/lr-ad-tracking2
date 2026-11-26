<?php

namespace App\Modules\Auth\Requests;

use App\Modules\Auth\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('create', User::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'username' => 'required|string|alpha_dash|max:255|unique:users',
            'roles' => ['sometimes', 'array'],
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => __('Loại tài khoản'),
        ];
    }

    public function messages()
    {
        return [
            'roles.*' => __('Nhóm tài khoản #:position không hợp lệ'),
        ];
    }
}
