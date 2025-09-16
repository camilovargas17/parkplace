<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Mostrar la vista de login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Procesar el login de un usuario.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Autenticar usuario
        $request->authenticate();

        // Regenerar sesión para evitar fixation attacks
        $request->session()->regenerate();

        // Obtener usuario autenticado
        $user = Auth::user();

        // 🚀 Redirección según rol
        if ($user->rol === 'administrador') {
            return redirect()->route('admin.dashboard'); // 🔹 irá a usuarios/dashboard_admin.blade.php
        } elseif ($user->rol === 'operador') {
            return redirect()->route('operador.dashboard'); // 🔹 irá a usuarios/dashboard_operador.blade.php
        }

        // Fallback (si no tiene rol definido)
        return redirect()->route('login')->withErrors([
            'email' => 'Tu cuenta no tiene un rol válido asignado.',
        ]);
    }

    /**
     * Cerrar sesión.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
