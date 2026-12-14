<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreInternRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'departmentId'           => 'required',
            'name'         => 'required',
            'address'          => 'nullable',
            'mobile'           => 'nullable',
            'bi'               => 'required|unique:interns',
            'birth_date'       => 'required|date|date_format:Y-m-d|before_or_equal:today|after_or_equal:' . \Carbon\Carbon::now()->subYears(120)->format('Y-m-d'),
            'nationality'      => 'nullable',
            'gender'           => 'required',
            'email'            => 'required|email|unique:interns',
            'internshipType'   => 'required|in:66 dias úteis,132 dias úteis',
            'internshipStart'  => 'required|date|date_format:Y-m-d',
            'institution'      => 'required|string'
        ];
    }
}
