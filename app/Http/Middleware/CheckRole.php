<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserRole;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $ur = UserRole::with('role')
            ->where('user_id', $request->user()->id)
            ->first();

        $role = $ur?->role?->nama_role;

        session(['user_role' => $role]);

        if (!in_array($role, $roles, true)) {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
