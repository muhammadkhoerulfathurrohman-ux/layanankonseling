<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthCheck
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Jika belum login, lempar ke halaman login
        if (!session()->get('logged_in')) {
            return redirect()->route('login');
        }

        // Jika role tidak sesuai, arahkan ke dashboard masing-masing
        if (session()->get('role') !== $role) {
            $current = session()->get('role');

            if ($current === 'admin') return redirect()->route('admin.dashboard');
            if ($current === 'guru')  return redirect()->route('guru.dashboard');
            return redirect()->route('siswa.dashboard');
        }

        return $next($request);
    }
}