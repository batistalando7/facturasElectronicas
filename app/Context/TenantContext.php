
<?php

namespace App\Context;

use App\Models\Tenant;
use App\Models\TenantUser;
use LogicException;

class TenantContext
{
    private ?TenantUser $membership = null;

    public function set(TenantUser $membership): void
    {
        $this->membership = $membership;
    }

    public function tenant(): ?Tenant
    {
        return $this->membership?->tenant;
    }

    public function membership(): ?TenantUser
    {
        return $this->membership;
    }

    public function role()
    {
        return $this->membership?->role;
    }

    public function id(): ?int
    {
        return $this->membership?->tenant_id;
    }

    public function isActive(): bool
    {
        return $this->membership !== null;
    }

    public function requireTenant(): Tenant
    {
        return $this->tenant()
            ?? throw new LogicException(
                'Não existe uma empresa activa no contexto actual.'
            );
    }

    public function clear(): void
    {
        $this->membership = null;
    }
}
