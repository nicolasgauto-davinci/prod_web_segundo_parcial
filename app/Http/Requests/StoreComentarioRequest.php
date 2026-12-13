<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComentarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:150'],
            'comentario' => ['required', 'string', 'max:1000'],
            'ranking' => ['required', 'integer', 'between:1,5']
        ];
    }
}
