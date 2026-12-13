<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'telefono' => ['required', 'string', 'regex:/^[0-9+\-\s]+$/', 'max:40'],
            'area' => ['required', 'string', Rule::in(array_keys(config('contacto.areas', [])))],
            'comentario' => ['required', 'string', 'max:2000'],
        ];
    }
}