<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Mostra o formulário "Esqueci minha senha".
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Envia o e-mail de redefinição de senha.
     */
    public function sendResetLink(Request $request)
    {
        // 1. Validação
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        // 2. Busca o usuário pelo e-mail
        $user = User::where('email', $data['email'])->first();

        // Resposta "genérica" para não vazar se o e-mail existe ou não
        if (! $user) {
            return back()->with('success', 'Se este e-mail estiver cadastrado, enviaremos o link de redefinição.');
        }

        // 3. Gera token personalizado usando o Password Broker do Laravel
        $token = Password::createToken($user);

        // 4. Monta a URL do link de redefinição
        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        // 5. Dispara o e-mail
        Mail::to($user->email)->send(new ResetPasswordMail($user, $token, $resetUrl));

        return back()->with('success', 'Se este e-mail estiver cadastrado, enviaremos o link de redefinição.');
    }
}
