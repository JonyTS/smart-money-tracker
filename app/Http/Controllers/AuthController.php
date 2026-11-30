<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('trading.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Bloquear acceso si el Admin desactivó la cuenta en MySQL
            if (Auth::user()->status !== 'ACTIVE') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Tu cuenta está bloqueada. Contacta al Administrador.',
                ])->onlyInput('email');
            }

            return redirect()->intended(route('trading.index'))
                ->with('msg', 'Bienvenido, ' . Auth::user()->name);
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas. Verifica tu correo y contraseña.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('msg', 'Sesión cerrada correctamente.');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('trading.index');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'EVAL',
            'max_lot'  => 5.00,
            'balance'  => 10000.00,
            'status'   => 'ACTIVE',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('trading.index')
            ->with('msg', 'Cuenta creada. ¡Bienvenido, ' . $user->name . '!');
    }
}