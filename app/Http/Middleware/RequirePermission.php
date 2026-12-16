<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\Authorization\PermissionService;

class RequirePermission
{
    public function __construct(private PermissionService $permissions)
    {
    }

    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = $request->user();

        if (! $user || ! $this->permissions->userCan($user, $permission)) {
            abort(403, 'Sem permissão para esta operação.');
        }

        return $next($request);
    }
}