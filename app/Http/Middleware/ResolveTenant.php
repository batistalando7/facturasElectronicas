<?php

namespace App\Http\Middleware;

use App\Context\TenantContext;
use App\Services\TenantResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{

    public function __construct(
        private TenantResolver $tenantResolver,
        private TenantContext $tenantContext,
    ) {}
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(401, 'Autenticação necessária.');
        }

        $tenantId = $request->session()->get('active_tenant_id');

        if (!is_numeric($tenantId) || (int) $tenantId <= 0) {
            abort(409, 'É necessário seleccionar uma empresa.');
        }

        $membership = $this->tenantResolver->resolve(
            $user,
            (int) $tenantId
        );

        $this->tenantContext->set($membership);

        try {
            return $next($request);
        } finally {
            $this->tenantContext->clear();
        }
    }
}
