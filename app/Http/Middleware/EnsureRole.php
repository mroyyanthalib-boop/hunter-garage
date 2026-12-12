<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (str_contains($request->path(), 'jasa-supplier')) {
            if ($request->isMethod('DELETE') && strtolower(auth()->user()->role ?? '') !== 'pembina') {
                return back()->with('error', 'Akses ditolak: Hanya Pembina yang dapat menghapus tarif jasa servis.');
            }
            return $next($request);
        }

        if (str_contains($request->path(), 'spareparts')) {
            return $next($request);
        }

        if ($request->is('admin/spareparts*')) {
            return $next($request);
        }

        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (isset($user->is_active) && !$user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan.']);
        }

        if (!in_array($user->role, $roles, true)) {
            $target = $user->role === 'pembina' ? route('pembina.dashboard') : route('admin.dashboard');
            return redirect($target)->withErrors(['role' => '']);
        }

        return $next($request);
    }
}