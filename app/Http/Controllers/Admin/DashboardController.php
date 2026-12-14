<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Secondment;
use App\Models\Intern;
use App\Models\Department;
use App\Models\EmployeeType;
use App\Models\EmployeeCategory;
use App\Models\Admin;
use App\Models\Leave;
use App\Models\Mobility;
use App\Models\User;
use App\Models\Vacation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {
        return view('admin.dashboard.index');
    }
}
