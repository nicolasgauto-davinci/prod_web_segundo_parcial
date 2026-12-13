<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation():void{
        $this->merge([
            'categoria_padre_id' => $this->input('categoria_padre_id') ?: null
        ]);
    }

    public function rules(): array
    {
        $categoria = $this->route('categoria');
        $padreId = $this->input('categoria_padre_id');

        $reglasPadre = [
            'nullable',
            Rule::exists('categorias', 'id')->whereNull('categoria_padre_id')
        ];

        if($categoria){
            $reglasPadre[] = Rule::notIn([$categoria->id]);
        }

        return [
            'categoria_padre_id' => $reglasPadre,
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')
                    ->ignore($categoria?->id)
                    ->where(function ($q) use ($padreId) {
                        return $padreId === null
                            ? $q->whereNull('categoria_padre_id')
                            : $q->where('categoria_padre_id', $padreId);
                    }),
            ],
        ];
    }
}
