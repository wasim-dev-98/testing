<?php

namespace Modules\User\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // protected function prepareForValidation()
    // {
    //     if ($this->phone) {
    //         $phone = preg_replace('/[^0-9]/', '', $this->phone);

    //         if (str_starts_with($phone, '0')) {
    //             $phone = '92' . substr($phone, 1);
    //         }

    //         $this->merge([
    //             'phone' => $phone
    //         ]);
    //     }
    // }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|unique:users,phone',
            // 'phone' => 'required|digits_between:10,15|unique:users,phone',
            'role' => 'required|in:male_teacher,female_teacher,parent',
            'password' => 'required|min:8|confirmed',
        ];
    }
}