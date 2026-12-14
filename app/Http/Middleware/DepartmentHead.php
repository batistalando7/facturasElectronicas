<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DepartmentHead
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         if (Auth::user()->role !== 'departmentHead') {
            return redirect()->back()->with('warning', 'Você não tem permissão para acessar esta página.');
        }
        return $next($request);
    }
}
