<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeamRequest extends FormRequest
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
            'name' => [
                'required',
                "regex:/(^[A-ZÀ-Ÿ][A-zÀ-ÿ']+\s(?:[A-zÀ-ÿ']\s?)*[A-ZÀ-Ÿ][A-zÀ-ÿ'-.]+$)/",
                'min:5',
                'max:255'
            ],
            'email' => [
                'nullable',
                'email:rfc,dns',
                'unique:users,email',
                'max:255'
            ],
            'team_type' => [
                'required',
                'exists:team_types,id'
            ],
            'lattes' => [
                'nullable',
                'url'
            ],
            'researchgate' => [
                'nullable',
                'url'
            ],
            'linkedin' => [
                'nullable',
                'url'
            ],
            'description' => [
                'required',
                'string'
            ],
            'dropzone-photo' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg',
                'max:2048'
            ]
        ];
    }
}
