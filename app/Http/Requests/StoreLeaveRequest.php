<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequest extends FormRequest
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
            'employeeId'   => 'required|integer|exists:employees,id',
            'departmentId' => 'required|integer|exists:departments,id',
            'leaveTypeId'  => 'required|integer|exists:leave_types,id',
            'leaveStart'   => 'required|date',
            'leaveEnd'     => 'required|date|after_or_equal:leaveStart',
            'reason'       => 'nullable|string',
        ];
    }
}
