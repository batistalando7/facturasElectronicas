<?php

namespace App\Services;

use App\Helpers\SlugHelper;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TenantRegistrationService
{
    /**
     * Regista uma empresa e associa o utilizador
     * autenticado como proprietário.
     */
    public function register(User $owner, array $data): Tenant
    {
        return DB::transaction(function () use ($owner, $data) {

            // 1. Criar a empresa
            $tenant = Tenant::create([
                'name' => $data['name'],
                'legal_name' => $data['legal_name'] ?? null,
                'slug' => SlugHelper::generate($data['name'], Tenant::class, 'slug', true),
                'tax_number' => $data['tax_number'] ?? null,
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'country_code' => $data['country_code'] ?? 'AO',
                'currency_code' => $data['currency_code'] ?? 'AOA',
                'timezone' => $data['timezone'] ?? 'Africa/Luanda',
                'status' => 'active',
            ]);

            // 2. Criar o papel de proprietário
            $ownerRole = $tenant->roles()->create([
                'name' => 'owner',
                'display_name' => 'Proprietário',
                'description' => 'Proprietário da empresa com acesso administrativo.',
                'is_system' => true,
            ]);

            // 3. Associar o utilizador à empresa
            TenantUser::create([
                'tenant_id' => $tenant->id,
                'user_id' => $owner->id,
                'role_id' => $ownerRole->id,
                'status' => 'active',
                'joined_at' => now(),
            ]);

            // 4. Atribuir TODAS as permissões existentes ao papel owner
            $ownerRole->permissions()->sync(
                Permission::pluck('id')->all()
            );

            return $tenant;
        });
    }
}
