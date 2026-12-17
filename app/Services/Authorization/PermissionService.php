<?php

namespace App\Services\Authorization;

use App\Context\TenantContext;
use App\Models\TenantUser;
use App\Models\User;

class PermissionService
{
    public function __construct(private TenantContext $context) {}

    public function userCan(User $user, string $permission): bool
    {
        $membership = $this->context->membership();

        if (! $membership || $membership->user_id !== $user->id) {
            return false;
        }

        return $membership->role?->permissions
            ->contains('name', $permission) ?? false;
    }

    public function permissionsFor(User $user): array
    {
        $membership = $this->context->membership();

        if (! $membership || $membership->user_id !== $user->id) {
            return [];
        }

        return $membership->role?->permissions->pluck('name')->all() ?? [];
    }

    /**
     * Verifica permissão num tenant específico (não no tenant activo).
     * Usado no CRUD de empresas, onde o alvo é uma empresa do utilizador.
     */
    public function userCanInTenant(User $user, int $tenantId, string $permission): bool
    {
        $membership = TenantUser::query()
            ->with('role.permissions')
            ->where('user_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->whereHas('tenant', fn($q) => $q->where('status', 'active'))
            ->first();

        if (! $membership) {
            return false;
        }

        return $membership->role?->permissions
            ->contains('name', $permission) ?? false;
    }
}
