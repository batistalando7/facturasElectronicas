<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Statute;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $response['departmentHead'] = Employee::whereHas('position', function ($query) {
            $query->where('name', 'Chefe de Departamento');
        })->get();
        return view('site.home.index', $response);
    }

    public function about()
    {
        return view('site.about.index');
    }

    public function statute()
    {
        $response['statute'] = Statute::orderBy('created_at', 'desc')->first();
        return view('site.statute.index', $response);
    }

    public function directors()
    {
        $role = 'Director';
        // traz todos os diretores em um array
        $response['directors'] = Employee::whereHas('position', function ($query) use ($role) {
            $query->where('name', 'LIKE', '%' . $role . '%');
        })->get();
        return view('site.directors.index', $response);
    }

    //exibe detalhes de um único diretor
    public function showDirector($id)
    {
        $response['director'] = User::findOrFail($id);
        return view('site.diretors.directorShow', $response);
    }

    /* public function contact()
    {
        return view('site.contact.index');
    } */
}
