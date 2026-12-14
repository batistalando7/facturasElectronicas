<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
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
            'departmentId' => 'nullable',
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\pL\s]+$/u'  // apenas letras 
            ],
            'address' => 'nullable',
            'mobile' => 'nullable',
            'biNumber' => 'required|string|max:16|unique:employees',
            'biPhoto' => 'nullable|file|mimes:pdf,jpeg,png,jpg',
            'birth_date' => [
                'required',
                'date',
                'date_format:Y-m-d',
                'before_or_equal:' . Carbon::now()->subYears(18)->format('Y-m-d'),   // ≥18 anos
                'after_or_equal:'  . Carbon::now()->subYears(120)->format('Y-m-d')  // ≤120 anos
            ],
            'nationality' => 'nullable',
            'gender' => 'nullable',
            'email' => ['required', 'email:rfc,dns', 'max:255', 'unique:employees,email'],
            'iban' => ['nullable', 'string', 'max:25', 'regex:/^AO06[0-9]{21}$/',],
            'employeeTypeId' => 'required|exists:employee_types,id',
            'employeeCategoryId' => 'required|exists:employee_categories,id',
            'positionId' => 'nullable|exists:positions,id',
            'roleId' => 'required|exists:roles,id',
            'specialtyId' => 'nullable|exists:specialties,id',
            'academicLevel' => 'nullable|string|max:255',
            'courseId' => 'nullable|exists:courses,id',
            'photo' => 'nullable|image',
            'entry_date' => 'required|date|date_format:Y-m-d',
            'processNumber' => 'required|string|unique:employees',
            'driverLicense' => 'nullable|string|max:255',
        ];
    }
}
