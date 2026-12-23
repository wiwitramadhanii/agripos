<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {

        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Admin dan kasir wajib memiliki cabang
        if (in_array($user->role, ['admin', 'kasir'])
            && !$user->branch_id) {
            abort(403, 'Akun belum terhubung dengan cabang.');
        }

        return $next($request);
    }
}
