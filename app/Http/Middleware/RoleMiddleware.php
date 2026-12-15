<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Silakan login dengan akun aktif.');
        }

        if (!in_array($user->role, $roles, true)) {
            $home = match ($user->role) {
                'pengguna' => 'menu',
                'kasir' => 'orders.manage',
                'manajer', 'admin' => 'dashboard',
                default => 'beranda',
            };
            return redirect()->route($home)->with('error', 'Level Anda tidak punya akses ke halaman itu.');
        }

        return $next($request);
    }
}