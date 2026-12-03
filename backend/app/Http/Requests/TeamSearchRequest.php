<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeamSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'q.required' => 'Informe o nome do time.',
            'q.min'      => 'Digite ao menos 2 caracteres.',
            'q.max'      => 'O termo de busca deve ter no máximo 100 caracteres.',
        ];
    }
}