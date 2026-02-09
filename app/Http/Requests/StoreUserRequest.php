<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'unique:users,email'],
            //ejercicio
            'hiring_date' => ['date', 'before_or_equal:today'],
            'dui' => ['required', 'string', 'unique:users,dui', 'regex:/^\d{8}-\d$/'],
            'phone_number' => ['string', 'regex:/^\d+$/'], //valida que sea una cadena numérica
            'birth_date' => ['required', 'date', 'before:today']
        ];
    }
}