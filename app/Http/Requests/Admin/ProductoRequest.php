<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $esEdicion = $this->route('producto') !== null;

        return [
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string'],
            'modelo' => ['required', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'gt:0'],
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->whereNotNull('categoria_padre_id')],
            'marca_id' => ['required', 'exists:marcas,id'],
            'imagen' => [$esEdicion ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'destacado' => ['nullable', 'boolean'],
        ];
    }
}