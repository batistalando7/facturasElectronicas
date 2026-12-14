<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use App\Notifications\VancationsRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class NotificationController extends Controller
{

    public function readAll()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back(); // volta à página
    }

    /* public function allReaded() {
        
        $employeeId = Auth::user()->employee;


        $employeeDepartmentId = Employee::where('id', $employeeId)->departmentId; 


        $admins = User::whereHas('employee', function($query) use ($employeeDepartmentId){
            $query->where('departmentId', $employeeDepartmentId);
        })->where('role', 'departmentHead');

        if ($admins->isNotEmpty()) {
            Notification::select('status')->status = true;
        }

        return redirect()->back()->with('success', 'Pronto');
    } */
    /* public function allReaded()
    {
        $user = Auth::user();

        // Verificar se é chefe de departamento
        if ($user->role !== 'departmentHead') {
            return redirect()->back()->with('error', 'Acesso negado.');
        }

        // Obter ID do departamento do chefe
        $departmentId = $user->employee->department_id;

        // Obter IDs dos funcionários do departamento
        $employeeIds = Employee::where('department_id', $departmentId)->pluck('id');

        // Marcar notificações como lidas
        foreach ($employeeIds as $employeeId) {
            $employee = Employee::find($employeeId);
            if ($employee) {
                $employee->unreadNotifications->markAsRead();
            }
        }

        return redirect()->back()->with('success', 'Notificações marcadas como lidas.');
    } */
}
