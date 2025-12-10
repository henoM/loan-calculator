<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculateLoanRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'principal' => ['required', 'numeric', 'min:0.01'],
            'annual_interest_rate' => ['required', 'numeric', 'min:0.01'],
            'term_years' => ['required', 'integer', 'min:1'],
            'monthly_extra_payment' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}

