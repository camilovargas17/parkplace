<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Mostrar la vista de registro.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Manejar una solicitud de registro entrante.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 🔹 Validamos el formulario
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],   // 👈 usamos "nombre"
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:usuarios,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 🔹 Crear el usuario
        $user = User::create([
            'nombre'   => $request->nombre,   // 👈 guardamos en "nombre"
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'rol'      => 'operador', // 👈 rol por defecto (puedes cambiarlo o pasarlo desde el formulario)
        ]);

        // 🔹 Disparamos evento de usuario registrado
        event(new Registered($user));

        // 🔹 Autenticamos al usuario recién creado
        Auth::login($user);

        // 🔹 Redirigimos según rol
        if ($user->rol === 'administrador') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->rol === 'operador') {
            return redirect()->route('operador.dashboard');
        }

        return redirect()->route('login');
    }
}
