<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'name' => ['string', 'max:255'],
            'lastname' => ['string', 'max:255'],
            'username' => ['string', 'max:255', 'unique:users,username'],
            'email' => ['email', 'unique:users,email'],
            //ejercicio
            'hiring_date' => ['date', 'before_or_equal:today'],
            'dui' => ['string', 'unique:users,dui', 'regex:/^\d{8}-\d$/'],
            'phone_number' => ['string', 'regex:/^\d+$/'], //valida que sea una cadena numérica
            'birth_date' => ['date', 'before:today']
        ];
    }
}
