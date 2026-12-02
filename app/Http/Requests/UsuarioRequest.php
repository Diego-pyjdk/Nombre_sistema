<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Validation\Rule;

class UsuarioRequest extends CrudRequest
{
    protected string $recurso = 'usuarios';

    public function rules(): array
    {
        $usuario = $this->route('usuario');
        $correoUnico = Rule::unique('users', 'email');
        if ($usuario) {
            $correoUnico->ignoreModel($usuario);
        }

        return [
            'name' => ['bail', 'required', 'string', 'max:255'],
            'email' => ['bail', 'required', 'string', 'max:255', 'email', $correoUnico],
            'password' => [
                'bail', $usuario ? 'nullable' : 'required', 'string', 'min:8',
                function (string $attribute, string $value, Closure $fail): void {
                    if (strlen($value) > 72) {
                        $fail('La contraseña no puede superar 72 bytes.');
                    } elseif (str_contains($value, "\0")) {
                        $fail('La contraseña contiene un carácter no válido.');
                    }
                },
            ],
            'activo' => ['bail', 'required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
            'activo' => 'estado',
        ];
    }

    public function messages(): array
    {
        return [
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
            'activo.boolean' => 'Seleccione un estado válido.',
        ] + parent::messages();
    }
}
