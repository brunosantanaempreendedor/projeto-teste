<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    /**
     * Mostra a tela para digitar a nova senha.
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Faz a redefinição de senha de fato.
     */
    public function reset(Request $request)
    {
        // 1. Validar os dados do formulário
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // 2. Tenta redefinir a senha usando o Password Broker
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                // Atualiza a senha
                $user->password = Hash::make($password);

                // Atualiza o remember_token
                $user->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        // 3. Verifica o status retornado
        if ($status == Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Senha redefinida com sucesso! Você já pode acessar com a nova senha.');
        }

        // Se algo deu errado (token inválido/expirado, etc.)
        return back()
            ->withErrors(['email' => __($status)])
            ->withInput($request->only('email'));
    }
}
