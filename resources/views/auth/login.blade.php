<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>Login — Sistema de Teste de Gestão de Usuários</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#0f766e",
                        "primary-dark": "#0f5f59",
                        "surface": "#f8fafc",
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

<body class="min-h-screen bg-slate-100 font-sans text-slate-900">
    <div class="min-h-screen flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-5xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="hidden md:flex flex-col justify-between bg-gradient-to-br from-slate-900 via-slate-800 to-slate-700 p-10 text-white">
                    <div>
                        <span class="inline-flex rounded-full border border-white/25 bg-white/10 px-3 py-1 text-xs font-medium uppercase tracking-wide">
                            Sistema de Teste de Gestão de Usuários
                        </span>

                        <h1 class="mt-6 text-3xl font-bold leading-tight">
                            Controle de acessos, perfis e permissões em um só lugar.
                        </h1>

                        <p class="mt-4 text-sm text-slate-200">
                            Gerencie usuários com segurança, acompanhe atividades e mantenha sua operação organizada em tempo real.
                        </p>
                    </div>

                    <div class="space-y-4 text-sm text-slate-200">
                        <p>• Gestão centralizada de contas e níveis de acesso</p>
                        <p>• Login seguro com validação de credenciais</p>
                        <p>• Fluxo rápido para recuperação de senha</p>
                    </div>
                </div>

                <div class="p-6 sm:p-8 lg:p-10">
                    <div class="mb-8 text-center md:text-left">
                        <div class="mb-4 flex justify-center md:justify-start">
                            <img src="{{ asset('app/dist/img/logo-auth.png') }}" alt="Sistema de Teste de Gestão de Usuários"
                                class="h-12 w-auto" />
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900">Entrar na plataforma</h2>
                        <p class="mt-1 text-sm text-slate-500">Acesse com seu e-mail e senha cadastrados.</p>
                    </div>

                    <form action="{{ route('login') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">E-mail</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                                placeholder="voce@empresa.com" />
                            @error('email')
                                <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Senha</label>
                            <input type="password" name="password" id="password" required autocomplete="current-password"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                                placeholder="Digite sua senha" />
                            @error('password')
                                <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <label class="inline-flex items-center gap-2 text-slate-600">
                                <input type="checkbox" name="remember"
                                    class="h-4 w-4 rounded border-slate-300 text-primary focus:ring-primary/30" />
                                <span>Lembrar de mim neste dispositivo</span>
                            </label>

                            <a href="{{ route('forget.password') }}" class="text-primary hover:text-primary-dark">
                                Esqueceu a senha?
                            </a>
                        </div>

                        <button type="submit"
                            class="mt-2 inline-flex w-full items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/40">
                            Entrar
                        </button>
                    </form>

                    <div class="my-6 border-t border-slate-200"></div>

                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Cadastrar novo usuário</h3>
                        <p class="mt-1 mb-4 text-sm text-slate-500">Preencha os dados para criar uma conta de acesso.</p>

                        <form action="{{ route('register') }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label for="register_name" class="mb-1.5 block text-sm font-medium text-slate-700">Nome</label>
                                <input type="text" name="name" id="register_name" value="{{ old('name') }}" required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                                    placeholder="Nome completo" />
                            </div>

                            <div>
                                <label for="register_email" class="mb-1.5 block text-sm font-medium text-slate-700">E-mail</label>
                                <input type="email" name="email" id="register_email" value="{{ old('email') }}" required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                                    placeholder="voce@empresa.com" />
                            </div>

                            <div>
                                <label for="register_password" class="mb-1.5 block text-sm font-medium text-slate-700">Senha</label>
                                <input type="password" name="password" id="register_password" required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                                    placeholder="Crie uma senha" />
                            </div>

                            <div>
                                <label for="register_password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Confirmar senha</label>
                                <input type="password" name="password_confirmation" id="register_password_confirmation" required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                                    placeholder="Repita a senha" />
                            </div>

                            <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-lg border border-primary bg-white px-4 py-2.5 text-sm font-semibold text-primary shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary/30">
                                Cadastrar usuário
                            </button>
                        </form>
                    </div>

                    <p class="mt-6 text-center text-xs text-slate-500 md:text-left">
                        Acesso restrito para usuários autorizados.
                    </p>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.includes.toasts')
</body>

</html>
