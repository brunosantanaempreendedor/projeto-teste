<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct()
    {
        // Visitantes podem ver login; logout só autenticado
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Mostra a tela de login.
     * GET /login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Faz login do usuário.
     * POST /login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'password.required' => 'Informe sua senha.',
        ]);

        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => ['E-mail ou senha inválidos.'],
            ]);
        }

        // ✅ Login OK
        $request->session()->regenerate();

        $user = Auth::user();
        $permission = (int) ($user->permission ?? 0);

        if ((int) $permission === 1) {
            return redirect()->intended(route('dashboard'));
        }

        if ((int) $permission === 2) {
            return redirect()->intended(route('member.home'));
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('warning', 'Acesso permitido apenas pelo app. Baixe/abra o aplicativo e entre por lá.');
    }


    /**
     * Faz logout.
     * POST /logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout realizado com sucesso.');
    }
}
