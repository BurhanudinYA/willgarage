<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $currentRole = $request->query('role')
            ?? session('active_role')
            ?? ($request->user()->role ?? 'admin');

        if ($request->has('role')) {
            session(['active_role' => $request->query('role')]);
        }

        if (!in_array($currentRole, $roles, true)) {
            abort(403, 'Akses ditolak: Role Anda (' . $currentRole . ') tidak memiliki izin membuka halaman ini.');
        }

        return $next($request);
    }
}