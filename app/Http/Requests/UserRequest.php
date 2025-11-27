<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'name' => 'required|string|min:5',
            'email' => 'required|string|min:10',
            'password' => 'required|string|min:8'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => "Campo nome é obrigatório",
            'name.min' => "Campo nome precisa conter no mínimo :min caracteres",

            'email.required' => "Campo email é obrigatório",
            'email.min' => "Campo email precisa conter no mínimo :min caracteres",
            
            'password.required' => "Campo senha é obrigatório",
            'password.min' => "Campo senha precisa conter no mínimo :min caracteres"
        ];
    }
}
