<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

<<<<<<< HEAD
class RoleMiddleware {
    public function handle(Request $request, Closure $next, string ...$roles): Response {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasRole(...$roles)) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman ini.');
=======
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
>>>>>>> fitur/user-staff-jadwal-service
        }

        return $next($request);
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> fitur/user-staff-jadwal-service
