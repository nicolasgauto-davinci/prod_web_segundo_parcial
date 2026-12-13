<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $perfil = $this->route('perfil');

        return [
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('perfiles', 'nombre')->ignore($perfil?->id)
            ],
            'secciones' => ['required', 'array'],
            'secciones.*' => ['integer', 'exists:secciones,id']
        ];
    }
}
