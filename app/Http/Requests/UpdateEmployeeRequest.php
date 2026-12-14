<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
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
        $employee = $this->route('employee');
        $id = $employee ? $employee->id : null;
        return [
            'departmentId'  => 'nullable',
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s]+$/u'],
            'address' => 'nullable',
            'mobile' => 'nullable',
            'biNumber' => 'required|string|max:16|unique:employees,biNumber,' . $id,
            'biPhoto' => 'nullable|file|mimes:pdf,jpeg,png,jpg',
            'birth_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:-18 years', 'after_or_equal:-120 years'],
            'email' => ['required', 'email:rfc,dns', 'max:255', 'unique:employees,email,' . $id],
            'iban' => ['nullable', 'string', 'max:25', 'regex:/^AO06[0-9]{21}$/',],
            'employeeTypeId'     => 'required|exists:employee_types,id',
            'employeeCategoryId' => 'required|exists:employee_categories,id',
            'nationality'        => 'nullable',
            'positionId' => 'nullable|exists:positions,id',
            'academicLevel'      => 'nullable|string|max:255', // Adicionado
            'courseId'           => 'nullable|exists:courses,id', // Adicionado
            'processNumber'      => 'required|string|unique:employees,processNumber,' . $id,
            'driverLicense'      => 'nullable|string|max:255',
        ];
    }
}
