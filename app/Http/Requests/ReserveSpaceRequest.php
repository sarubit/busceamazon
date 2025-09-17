<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReserveSpaceRequest extends FormRequest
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
            'institution' => [
                'required',
                'min:5',
                'max:255'
            ],
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255'
            ],
            'phone' => [
                'required',
                'regex:/^\(\d{2}\)\s?\d{5}-\d{4}$/'
            ],
            'startDate' => [
                'required',
                'date_format:Y-m-d\TH:i'
            ],
            'endDate' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'after_or_equal:startDate'
            ],
            'message' => [
                'required',
                'min:5',
                'max:1000'
            ]
        ];
    }
}
