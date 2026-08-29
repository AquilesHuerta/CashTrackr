<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class SingupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function messages() : array{
        return [ 
            'name.required'=>'El campo es obligatorio',
            'email.required'=>'El campo es obligatorio',
            'email.email'=>'Correo no valido',
            'email.unique'=>'correo invalido use otro',
            'password.required'=>'El campo es obligatorio',
            'password.confirmed'=>'Las contraseñas no son iguales',
            'password.letters'=>'Al menos un letra',
            'password.min'=>'Minimo de catacteres deben de ser :min',
            'password.mixed'=>'Un letra minuscula y mayuscula ',
            'password.symbols'=>'Debe llevar un caracter especial',
            'password.numbers'=>'Debe tener al menos un numero',
            'password.uncompromised'=>'contraseña insegura cambiala maldito'
        ];
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    
    public function rules(): array{
        return [
            'name' => ['required','string'],
            'email' => ['required','email', 'unique:users,email'],
            'password' => ['required','confirmed',
            Password::min(4)->letters()
            #->mixedCase()->symbols()->numbers()
             ->uncompromised()           
            ]
        ];
    }
}
