<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function redirectByRole(string $role): string
    {
        return $role === 'pembina'
            ? route('pembina.dashboard')
            : route('admin.dashboard');
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect($this->redirectByRole((string) Auth::user()->role));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if (isset($user->is_active) && !$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'Akun Anda sedang dinonaktifkan.']);
        }

        $roleLabel = $user->role === 'pembina' ? 'Pembina' : 'Admin';

        return redirect($this->redirectByRole((string) $user->role))
            ->with('success', "Selamat datang di Hunter Garage, {$user->name} ({$roleLabel}).");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sesi.');
    }
}