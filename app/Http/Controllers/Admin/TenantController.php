<?php

namespace App\Http\Controllers\Admin;

use App\Class\ActivityLog;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTenantRequest;
use App\Http\Requests\UpdateTenantRequest;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Services\Authorization\PermissionService;
use App\Services\TenantRegistrationService;
use Illuminate\Http\Request;

class TenantController extends Controller
{

    public function __construct(
        private PermissionService $permissions,
        private TenantRegistrationService $registration,
        private ActivityLog $logger
    ) {}

    public function index(Request $request)
    {
        $memberships = TenantUser::query()
            ->with(['tenant', 'role'])
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->whereHas('tenant', fn($q) => $q->whereNull('deleted_at'))
            ->orderBy('id')
            ->get();

        return view('admin.tenants.list.index', compact('memberships'));
    }

    public function create()
    {
        return view('admin.tenants.create.index');
    }

    public function store(StoreTenantRequest $request)
    {
        $tenant = $this->registration->register(
            $request->user(),
            $request->validated()
        );

        $this->logger->log('tenat', 'Empresa cadastrado', 'Empresa ' . $tenant->name . ' criada com sucesso.', null);
        return redirect()->route('admin.tenants.list')->with('success', 'Empresa ' . $tenant->name . ' criada com sucesso.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Request $request, int $id)
    {
        $this->authorizeManage($request, $id);

        $tenat = Tenant::findOrFail($id);

        return view('admin.tenants.edit.index');
    }

    public function update(UpdateTenantRequest $request, int $id)
    {
        $this->authorizeManage($request, $id);

        $tenant = Tenant::findOrFail($id);

        $data = $request->validated();

        if (empty($data['slug'])) {
            $data['slug']->unset();
        }

        $tenant->update($data);

        $this->logger->log('tenant', 'Actualizou empresa', 'Empresa ' . $tenant->name . ' actualizada com sucesso.', null);

        return redirect()->route('admin.tenant.list')->with('success', 'Empresa ' . $tenant->name . ' actualizada com sucesso.');
    }

    public function destroy(Request $request, int $id)
    {
        $this->authorizeManage($request, $id);

        $tenant = Tenant::findOrFail($id);

        // Não permitir eliminar a única empresa do utilizador
        $activeMemberships = TenantUser::query()
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->whereHas('tenant', fn($q) => $q->whereNull('deleted_at'))
            ->count();

        if ($activeMemberships <= 1) {
            return back()->with('error', 'Não é possível eliminar a única empresa activa.');
        }

        $tenant->delete();

        $this->logger->log('tenant', 'Deletou empresa', 'Empresa ' . $tenant->name . ' criada com sucesso.', null);

        return redirect()->route('admin.tenant.list')->with('success', 'Empresa ' . $tenant->name . ' deletada com sucesso.');
    }

    /**
     * Garante que o utilizador tem company.manage no tenant alvo.
     */
    private function authorizeManage(Request $request, int $tenantId): void
    {
        if (! $this->permissions->userCanInTenant(
            $request->user(),
            $tenantId,
            'company.manage'
        )) {
            abort(403, 'Sem permissão para gerir esta empresa.');
        }
    }
}
