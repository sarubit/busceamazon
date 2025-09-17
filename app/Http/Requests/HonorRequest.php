<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HonorRequest extends FormRequest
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
            'name' => ['required', 'string'],
            'date' => ['nullable', 'date'],
            'project_name' => ['nullable', 'string'],
            'organization_name' => ['required', 'string'],
            'description' => ['nullable', 'string', 'max:500'],
            'dropzone-photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048']
        ];
    }
}
