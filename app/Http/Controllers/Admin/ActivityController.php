<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    public function index(){
        $activities = Activity::with('causer')->latest();
        return view('admin.activity.index', [
            'activities' => $activities->get(),
        ]);
    }
}
