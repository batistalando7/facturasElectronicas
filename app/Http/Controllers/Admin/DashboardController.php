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
        //Nome do usiário logado
        $response['userName'] = Employee::where('id', Auth::user()->id)->first();
        // Total de funcionários (ativos + reformados, sem estagiários)
        $response['totalEmployees'] = Employee::count();

        // Ativos: Exclui os destacados
        $response['activeEmployees'] = Employee::where('status', true)
            ->whereDoesntHave('secondments')
            ->count();

        // Só reformados
        $response['retiredEmployees'] = Employee::where('status', false)->count();

        // para os que mudaram de departamento
        $response['transferedEmployees'] = Mobility::count();

        // para os que estão em férias
        $response['vacationedEmployees'] = Vacation::where('status', 'Validado')->count();

        // para os que estão em licença
        $response['leavedEmployees'] = Leave::where('status', 'Validado')->count();

        // Destacados: Apenas funcionários que ainda estão activos
        $response['highlightedEmployees'] = Secondment::whereHas('employee', function ($q) {
            $q->where('status', true);
        })->distinct('employeeId')
            ->count('employeeId');

        // Total de estagiários
        $response['totalInterns'] = Intern::count();

        // Funcionários efetivos e contratados (apenas nos ativos não destacados)
        $response['permanentEmployees'] = Employee::whereHas('employeeType', function ($query) {
            $query->where('name', 'Efectivo');
        })->where('status', true)
            ->whereDoesntHave('secondments')
            ->count();

        $response['contractEmployees'] = Employee::whereHas('employeeType', function ($query) {
            $query->where('name', 'Contratado');
        })->where('status', true)
            ->whereDoesntHave('secondments')
            ->count();

        // Funcionários por categoria (simples, contagem direta)
        $categoryData = EmployeeCategory::withCount('employees')
            ->get()
            ->map(function ($category) {
                $count = isset($category->employees_count) ? $category->employees_count : 0;
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'count' => $count
                ];
            })->filter(function ($category) {
                return $category['count'] > 0; // Filtra categorias sem funcionários
            })->values();

        // Chefes de departamento
        $response['departmentHeads'] = Employee::whereHas('position', function ($query) {
            $query->where('name', 'Chefe de Departamento');
        })->get();

        // Passar dados a JS em JSON (valores re-indexados)
        $response['categoryDataJson'] = $categoryData->toJson();

        $response['effectivePercentage'] = $response['activeEmployees'] > 0
            ? round(($response['permanentEmployees'] / $response['activeEmployees']) * 100)
            : 0;

        $response['contractPercentage'] = $response['activeEmployees'] > 0
            ? round(($response['contractEmployees'] / $response['activeEmployees']) * 100)
            : 0;
        //total de pedidos de férias aprovados
        $response['vacationRequests'] = Vacation::where('status', 'Aprovado')->count();

        // Total de pedidos de liceças aprovados
        $response['leaveRequests'] = Leave::where('status', 'Aprovado')->count();

        /* notifications */
        /* $admin = auth()->user();
        $response['notifications'] = $admin->notifications()->limit(5)->get(); */
        /* end notifications */

        return view('admin.dashboard.index', $response);
    }
}
