<?php
namespace App\Services;

use App\Models\TenantUser;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

class TenantResolver
{
    public function resolve(User $user, int $tenantId): TenantUser
    {
        $membership = TenantUser::query()
            ->with(['tenant', 'role.permissions'])
            ->where('user_id', $user->id)
            ->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->whereHas('tenant', function ($query) {
                $query->where('status', 'active');
            })
            ->whereHas('role', function ($query) {
                $query->whereColumn(
                    'roles.tenant_id',
                    'tenant_user.tenant_id'
                );
            })
            ->first();

        if (!$membership) {
            throw new AuthorizationException(
                'Não tens acesso activo a esta empresa.'
            );
        }

        return $membership;
    }
}
