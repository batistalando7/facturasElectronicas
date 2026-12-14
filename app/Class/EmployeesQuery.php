<?php

namespace App\Class;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;

class EmployeesQuery
{
    public function filteredEmployeesQuery(Request $request): Builder
    {
        $query = Employee::query();

        if ($request->filled('start_date') || $request->filled('end_date')) {
            $request->validate([
                'start_date' => 'required|date',
                'end_date'   => 'required|date|after_or_equal:start_date',
            ]);

            $start = Carbon::parse($request->start_date)->startOfDay();
            $end = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('created_at', [$start, $end]);
        }

        foreach (
            [
                'employeeTypeId' => 'employeeTypeId',
                'employeeCategoryId' => 'employeeCategoryId',
                'courseId' => 'courseId',
                'specialityId' => 'specialtyId',
                'positionId' => 'positionId',
                'departmentId' => 'departmentId',
                'entryDate' => 'entry_date',
                'roleId' => 'roleId',
                'status' => 'status',
            ] as $requestKey => $column
        ) {
            if ($request->filled($requestKey)) {
                $query->where($column, $request->input($requestKey));
            }
        }

        if ($request->filled('academicLevel')) {
            $query->where('academicLevel', 'like', '%' . $request->academicLevel . '%');
        }

        return $query;
    }
}
