<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>Esqueci minha senha — Sistema de Teste de Gestão de Usuários</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#2563eb",
                        "primary-dark": "#1d4ed8",
                        "primary-soft": "#dbeafe",
                    },
                    fontFamily: {
                        sans: ["Inter", "system-ui", "sans-serif"],
                    },
                },
            },
        };
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>

<body class="min-h-screen bg-slate-100 font-sans">
    <div class="flex min-h-screen items-center justify-center px-4 py-6">
        <div
            class="w-full max-w-5xl overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200 flex flex-col md:flex-row">

            {{-- COLUNA ESQUERDA - BANNER / MARKETING --}}
            <div
                class="relative hidden w-full md:flex md:w-1/2 flex-col justify-between bg-gradient-to-br from-primary-dark via-primary to-indigo-500 text-white p-8 lg:p-10">

                <div class="flex items-center gap-2 text-xs font-medium uppercase tracking-wide">
                    <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-3 py-1">
                        <span class="inline-block h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        Sistema de Teste de Gestão de Usuários
                    </span>
                </div>

                <div class="mt-8 space-y-5">
                    <h1 class="text-3xl lg:text-4xl font-bold leading-snug">
                        Recuperação de acesso
                        <span class="text-primary-soft">com segurança.</span>
                    </h1>
                    <p class="text-sm lg:text-base text-slate-100/90 max-w-md">
                        Informe o e-mail cadastrado e enviaremos um link para você criar uma nova senha
                        e voltar ao sistema com segurança.
                    </p>

                    <div class="grid grid-cols-1 gap-3 text-sm lg:text-xs mt-6">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 flex h-7 w-7 items-center justify-center rounded-full bg-white/10">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75 11.25 15 15 9.75M21 12A9 9 0 1 1 3 12a9 9 0 0 1 18 0Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold">Processo seguro</p>
                                <p class="text-slate-100/80">Seu acesso é protegido com token de uso único e tempo limitado.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="mt-1 flex h-7 w-7 items-center justify-center rounded-full bg-white/10">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold">Sem perda de tempo</p>
                                <p class="text-slate-100/80">Em poucos minutos você recebe o link por e-mail e redefine sua senha.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="mt-1 flex h-7 w-7 items-center justify-center rounded-full bg-white/10">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 10.5V6.75A4.5 4.5 0 0 0 12 2.25 4.5 4.5 0 0 0 7.5 6.75v3.75M6 10.5h12v9.75H6V10.5Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold">Dados protegidos</p>
                                <p class="text-slate-100/80">Boas práticas de segurança e criptografia para proteger as informações.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between text-xs text-slate-100/80">
                    <span>© {{ date('Y') }} • Sistema de Teste</span>
                    <span>Segurança de dados e acesso criptografado</span>
                </div>

                <div
                    class="pointer-events-none absolute -right-8 -top-8 h-40 w-40 rounded-full bg-white/10 blur-3xl opacity-50">
                </div>
            </div>

            {{-- COLUNA DIREITA - FORM ESQUECI MINHA SENHA --}}
            <div class="w-full md:w-1/2 bg-white px-6 py-8 sm:px-8 lg:px-10 flex items-center">
                <div class="w-full">
                    <div class="mb-6 text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-start mb-4">
                            <img src="{{ asset('app/dist/img/logo-auth.png') }}" alt="Sistema de Teste de Gestão de Usuários"
                                class="h-12 md:h-16 lg:h-20 w-auto" />
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900">
                            Esqueceu sua senha?
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Informe seu e-mail de acesso para receber o link de redefinição de senha.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('forget.email') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">
                                E-mail cadastrado
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                autocomplete="email"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                                placeholder="voce@empresa.com" />
                            @error('email')
                                <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit"
                            class="mt-2 inline-flex w-full items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/40">
                            Enviar link de redefinição
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.includes.toasts')
</body>

</html>
