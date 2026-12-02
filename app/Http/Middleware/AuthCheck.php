<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthCheck
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!session('logged_in')) {
            return redirect()->route('login');
        }

        if (empty($roles)) {
            return $next($request);
        }

        $currentRole = session('role');
        if (!in_array($currentRole, $roles, true)) {
            return match ($currentRole) {
                'admin' => redirect()->route('admin.dashboard'),
                'guru' => redirect()->route('guru.dashboard'),
                'siswa' => redirect()->route('siswa.dashboard'),
                default => redirect()->route('login'),
            };
        }

        return $next($request);
    }
}
