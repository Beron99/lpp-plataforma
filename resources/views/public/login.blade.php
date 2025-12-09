@extends('layouts.public')

@section('content')
<div class="min-h-screen py-20 bg-slate-50 flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-slate-100">
        <div class="text-center mb-8">
            <span class="material-icons-round text-4xl text-primary-600 mb-2">lock</span>
            <h1 class="font-display text-2xl font-bold text-dark-900">Acesse sua Conta</h1>
            <p class="text-dark-500">Entre para continuar sua jornada</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label for="email" class="block text-sm font-medium text-dark-700 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gray-400 material-icons-round text-lg">email</span>
                    <input type="email" name="email" id="email" required 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 focus:border-primary-500 focus:ring-primary-500 text-sm"
                           placeholder="seu@email.com" value="{{ old('email') }}">
                </div>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="senha" class="block text-sm font-medium text-dark-700 mb-1">Senha</label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gray-400 material-icons-round text-lg">vpn_key</span>
                    <input type="password" name="senha" id="senha" required 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 focus:border-primary-500 focus:ring-primary-500 text-sm"
                           placeholder="Sua senha">
                </div>
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <span class="text-dark-600">Lembrar de mim</span>
                </label>
                <a href="#" class="text-primary-600 hover:underline">Esqueceu a senha?</a>
            </div>

            <button type="submit" class="w-full py-3 bg-dark-900 text-white font-bold rounded-xl hover:bg-primary-600 transition-all duration-300 shadow-lg hover:shadow-primary-500/25">
                Entrar
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-center text-sm text-dark-500">
            Ainda não é membro? 
            <a href="{{ route('landing') }}#pacotes" class="text-primary-600 font-bold hover:underline">Assine agora</a>
        </div>
    </div>
</div>
@endsection
