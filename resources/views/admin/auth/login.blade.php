<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Painel Administrativo</h1>
            <p class="text-gray-500">Acesso Restrito</p>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gray-400 material-icons-round text-lg">email</span>
                    <input type="email" name="email" id="email" required 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 focus:border-primary-600 focus:ring-primary-600 sm:text-sm"
                           value="{{ old('email') }}" autofocus>
                </div>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gray-400 material-icons-round text-lg">lock</span>
                    <input type="password" name="password" id="password" required 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 focus:border-primary-600 focus:ring-primary-600 sm:text-sm">
                </div>
            </div>

            <button type="submit" class="w-full py-3 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-colors shadow-lg shadow-primary-500/30">
                Entrar no Painel
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <a href="/" class="text-sm text-gray-500 hover:text-gray-800">Voltar para o site</a>
        </div>
    </div>
</body>
</html>
