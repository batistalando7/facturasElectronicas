<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVacationRequest extends FormRequest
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
            'employeeId' => 'required|exists:employees,id',
            'vacationType' => 'required|in:22 dias úteis,11 dias úteis',
            'vacationStart' => 'required|date',
            'manualHolidays' => 'nullable|array',
            'manualHolidays.*' => 'nullable|date',
            'supportDocument' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xlsx',
        ];
    }
}
