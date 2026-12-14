<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    public function index(){
        $user = auth()->user();
        $activities = Activity::with('causer')->latest();

        if ($user->role !== 'admin') {
            if ($user->role === 'departmentHead' && $user->employee) {
                $departmentId = $user->employee->department_id;

                if ($departmentId) {
                    $userIds = User::whereHas('employee', function ($query) use ($departmentId) {
                        $query->where('department_id', $departmentId);
                    })->select('id');

                    $activities->where('causer_type', $user->getMorphClass())
                        ->whereIn('causer_id', $userIds);
                } else {
                    $activities->where('causer_type', $user->getMorphClass())
                        ->where('causer_id', $user->getKey());
                }
            } else {
                $activities->where('causer_type', $user->getMorphClass())
                    ->where('causer_id', $user->getKey());
            }
        }

        return view('admin.activity.index', [
            'activities' => $activities->get(),
        ]);
    }
}
