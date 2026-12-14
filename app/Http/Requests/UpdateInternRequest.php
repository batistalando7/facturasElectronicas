<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateInternRequest extends FormRequest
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
        $id = $this->route('intern')->id;
        return [
            'depart'           => 'required',
            'name'         => 'required',
            'address'          => 'nullable',
            'mobile'           => 'nullable',
            'bi'               => 'required|unique:interns,bi,' . $id,
            'email'            => 'required|email|unique:interns,email,' . $id,
            'nationality'      => 'nullable',
            'internshipType'   => 'required|in:66 dias úteis,132 dias úteis',
            'internshipStart'  => 'required|date|date_format:Y-m-d',
            'institution'      => 'required|string'
        ];
    }
}
