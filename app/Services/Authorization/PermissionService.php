<?php

namespace App\Services\Authorization;

use App\Context\TenantContext;
use App\Models\User;

class PermissionService
{
    public function __construct(private TenantContext $context)
    {
    }

    public function userCan(User $user, string $permission): bool
    {
        $membership = $this->context->membership();

        if (! $membership) {
            return false;
        }

        if ($membership->user_id !== $user->id) {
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
}