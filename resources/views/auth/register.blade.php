<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
    <div class="w-full max-w-md p-8 bg-white rounded-lg shadow-lg">
        <h2 class="mb-6 text-2xl font-bold text-center">Cadastro</h2>

        @if ($errors->any())
            <div class="p-3 mb-4 text-red-700 bg-red-200 border border-red-400 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="name" class="block mb-1 font-semibold">Nome</label>
                <input type="text" name="name" id="name" class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200" required>
            </div>

            <div class="mb-4">
                <label for="email" class="block mb-1 font-semibold">E-mail</label>
                <input type="email" name="email" id="email" class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200" required>
            </div>

            <div class="mb-4">
                <label for="password" class="block mb-1 font-semibold">Senha</label>
                <input type="password" name="password" id="password" class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200" required>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block mb-1 font-semibold">Confirme a Senha</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200" required>
            </div>

            <button type="submit" class="w-full px-4 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700">Cadastrar</button>
        </form>

        <p class="mt-4 text-center">
            Já tem uma conta? <a href="{{ route('login') }}" class="text-blue-600">Faça login</a>
        </p>
    </div>
</body>
</html>
