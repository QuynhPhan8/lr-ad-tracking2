<?php

namespace App\Modules\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('update', $this->user);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        //$this->user là {user} trong route
        //$this->user() là user gửi request
        $userId = $this->user ? $this->user->id : $this->user()->id;

        return [
            'username' => ['required', 'string', 'alpha_dash', 'max:255', Rule::unique('users')->ignore($userId)],
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'max:255',
                'email',
                Rule::unique('users')->ignore($userId),
            ],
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
