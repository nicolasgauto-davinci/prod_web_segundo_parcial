<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $usuario = $this->route('usuario');
        $esEdicion = $usuario !== null;

        return [
            'nombre' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('usuarios', 'email')->ignore($usuario?->id),
            ],
            'password' => $esEdicion
                ? ['nullable', 'string', 'min:8']
                : ['required', 'string', 'min:8'],
            'perfil_id' => ['nullable', 'integer', 'exists:perfiles,id'],
        ];
    }
}
