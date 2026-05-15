@component('mail::message')
# Olá, {{ $user->name ?? 'Usuário' }}

Recebemos uma solicitação para redefinir a senha da sua conta na **{{ config('app.name') }}**.

Clique no botão abaixo para criar uma nova senha:

@component('mail::button', ['url' => $resetUrl])
Redefinir minha senha
@endcomponent

Se você **não** solicitou essa alteração, pode ignorar este e-mail com segurança.

> Por segurança, este link é válido por um tempo limitado.
> Caso expire, basta solicitar uma nova redefinição de senha na tela de login.

Atenciosamente,
{{ config('app.name') }}
@endcomponent
