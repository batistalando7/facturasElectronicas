<?php

namespace App\Http\Controllers\Admin;

use App\Class\ActivityLog;
use App\Helpers\SlugHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{
    protected $logger;

    public function __construct()
    {
        $this->logger = new ActivityLog();
    }


    public function index()
    {
        $response['users'] = User::orderByDesc('id')->get();

        return view('admin.user.list.index', $response);
    }

    public function create()
    {
        $response['employees'] = Employee::all();
        return view('auth.register', $response);
    }

    public function store(StoreUserRequest $request)
    {

        // Se um funcionário for selecionado, use os dados do funcionário para criar o usuário
        if ($request->employeeId !== null) {

            $employee = Employee::find($request->employeeId);
        }

        $password = Hash::make($request->password);
        $slug = SlugHelper::generate($request->name, User::class, 'slug');
        $user = User::create($request->validated() + [
            'name' => $employee->name ?? $request->name,
            'email' => $employee->email ?? $request->email,
            'password' => $password,
            'slug' => $employee->slug ?? $slug,
        ]);

        $this->logger->log('user', $user, 'Cadastrou novo Utilizador');

        return redirect()->route('admin.user.index')->with('success', 'Cadastrado com sucesso!');
    }

    public function show(User $user)
    {
        if ($user->employeeId) {
            $response['employee'] = Employee::find($user->employeeId);
        } else {
            $response['employee'] = null;
        }
        $logs = Activity::with('causer')
            ->where('causer_id', $user->id)
            ->where('causer_type', User::class)
            ->orderBy('created_at', 'desc')
            ->get();
        $response['logs'] = $logs;

        $response['user'] = $user;

        // inicio Verificando se usuário é diretor para o input de assinatura
        $response['condition'] = false;
        if ($user->employee && $user->employee->positionId) {
            $employeePosition = Position::findOrFail($user->employee->positionId)->name;
            if (str_contains(strtolower($employeePosition), 'director geral')) {
                $response['condition'] = true;
            };
        };
        // fim Verificando se usuário é diretor para o input de assinatura

        //preparando a tradução dos nomes
        $response['role'] = [
            'admin' => 'Administrador',
            'departmentHead' => 'Chefe de Departamento',
            'employee' => 'Funcionário'
        ];

        return view('admin.user.details.index', $response);
    }

    public function edit(User $user)
    {
        $response['user'] =  $user;

        if ($user->employeeId) {
            $response['employee'] = Employee::find($user->employeeId);
        } else {

            $response['employees'] = Employee::all();
        }
        return view('admin.user.edit.index', $response);
    }

    public function update(UpdateUserRequest $request, User $user)
    {

        if ($request->employeeId !== null) {
            $employee = Employee::find($request->employeeId);
        }
        $user->update($request->validated() + [
            'name' => $employee->name ?? $request->name,
            'email' => $employee->email ?? $request->email,
        ]);

        $this->logger->log('user', $user, 'Actualizou o Utilizador', [
            'campos_alterados' => $this->logger->getChangedProperties($user),
        ]);

        // Se um funcionário for selecionado, atualize o campo employeeId do usuário
        $employee->userId = $user->id;
        $employee->save();

        return redirect()->route('admin.user.index')->with('success', 'actualizado com sucesso!.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        $this->logger->log('user', $user, 'Excluiu o Utilizador');
        return redirect()->route('admin.user.index')->with('success', 'Deletado com sucesso!.');
    }

    //salvando a assinatura do riretor
    public function saveSignature(Request $request, User $user)
    {

        $request->validate(
            [
                'signature' => ['required', 'image', 'mimes:png']
            ],
            [
                'signature.required' => 'Selecione uma imagem',
                'signature.image' => 'Deve ser uma imagem',
                'signature.mimes' => 'Deve ser no formato PGN'
            ]
        );

        $imageName = null;
        if ($request->hasFile('signature')) {
            // Apagar assinatura antiga se existir
            if ($user->signature) {
                $oldPath = public_path('assinaturas/' . $user->signature);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $image = $request->file('signature');
            $imageName = time() . '_' . $image->getClientOriginalName();
            /* $image->move(public_path('assinaturas'), $imageName); */
            $path = $image->storeAs('user/signature', $imageName, 'public');
            $user->signature = $path; // adicinando o nome na coleção
            // Salvar com nome definido
        }

        $user->save();

        return redirect()->back()->with('success', 'Anexado com sucesso!');
    }
}
