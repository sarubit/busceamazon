<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductionRequest extends FormRequest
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
            'production_type' => ['required', 'exists:production_types,id'],
            'title' => ['required', 'string'],
            'link' => ['nullable', 'url'],
            'abstract' => ['required', 'string'],
            'date' => ['required', 'string'],
        ];
    }
}
