<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>Redefinir senha — Plataforma Condominial</title>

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

            {{-- COLUNA ESQUERDA - BANNER --}}
            <div
                class="relative hidden w-full md:flex md:w-1/2 flex-col justify-between bg-gradient-to-br from-primary-dark via-primary to-indigo-500 text-white p-8 lg:p-10">

                <div class="flex items-center gap-2 text-xs font-medium uppercase tracking-wide">
                    <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-3 py-1">
                        <span class="inline-block h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        Portal do Síndico &amp; Administradora
                    </span>
                </div>

                <div class="mt-8 space-y-5">
                    <h1 class="text-3xl lg:text-4xl font-bold leading-snug">
                        Defina uma nova senha
                        <span class="text-primary-soft">com total segurança.</span>
                    </h1>
                    <p class="text-sm lg:text-base text-slate-100/90 max-w-md">
                        Escolha uma nova senha forte para garantir a proteção dos dados do seu condomínio
                        e dos Condomino.
                    </p>
                </div>

                <div class="mt-8 flex items-center justify-between text-xs text-slate-100/80">
                    <span>© {{ date('Y') }} • Sua plataforma condominial</span>
                    <span>Segurança de dados e acesso criptografado</span>
                </div>

                <div
                    class="pointer-events-none absolute -right-8 -top-8 h-40 w-40 rounded-full bg-white/10 blur-3xl opacity-50">
                </div>
            </div>

            {{-- COLUNA DIREITA - FORM REDEFINIR SENHA --}}
            <div class="w-full md:w-1/2 bg-white px-6 py-8 sm:px-8 lg:px-10 flex items-center">
                <div class="w-full">
                    <div class="mb-6 text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-start mb-4">
                            <img src="{{ asset('app/dist/img/logo-auth.png') }}" alt="Plataforma Condominial"
                                class="h-12 md:h-16 lg:h-20 w-auto" />
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900">
                            Redefinir senha
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Digite sua nova senha de acesso e confirme para concluir a redefinição.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                        @csrf

                        {{-- Token oculto --}}
                        <input type="hidden" name="token" value="{{ $token }}">

                        {{-- E-mail (readonly para evitar zoeira) --}}
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">
                                E-mail
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email', $email) }}"
                                required readonly
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-500 bg-slate-50 shadow-sm" />
                        </div>

                        {{-- Nova senha --}}
                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">
                                Nova senha
                            </label>
                            <input type="password" name="password" id="password" required autocomplete="new-password"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                                placeholder="Digite uma nova senha" />
                            @error('password')
                                <span class="mt-1 block text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Confirmar nova senha --}}
                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">
                                Confirmar nova senha
                            </label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                autocomplete="new-password"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                                placeholder="Repita a nova senha" />
                        </div>

                        <button type="submit"
                            class="mt-2 inline-flex w-full items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary/40">
                            Salvar nova senha
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.includes.toasts')
</body>

</html>
