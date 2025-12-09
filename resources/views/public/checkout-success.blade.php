@extends('layouts.public')

@section('content')
<div class="min-h-screen py-20 bg-slate-50">
    <div class="container mx-auto px-4 max-w-2xl text-center">
        <div class="bg-white rounded-3xl shadow-xl p-12">
            <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-6">
                <span class="material-icons-round text-5xl text-green-600">check_circle</span>
            </div>
            
            <h1 class="font-display text-3xl font-bold text-dark-900 mb-4">Compra Realizada com Sucesso!</h1>
            <p class="text-lg text-dark-500 mb-8">
                Obrigado por sua compra, {{ $pedido->membro->nome }}!<br>
                Você agora tem acesso completo ao conteúdo.
            </p>
            
            <div class="bg-slate-50 rounded-xl p-6 mb-8 text-left">
                <h3 class="font-bold text-dark-800 mb-4">Detalhes do Pedido #{{ $pedido->id }}</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-dark-500">Plano:</span>
                        <span class="font-medium text-dark-800">{{ $pedido->plano->nome }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-dark-500">Valor:</span>
                        <span class="font-medium text-dark-800">R$ {{ number_format($pedido->valor_total, 2, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-dark-500">Status:</span>
                        <span class="font-medium text-green-600">Aprovado</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-primary-50 border border-primary-200 rounded-xl p-6 mb-8">
                <h4 class="font-bold text-primary-800 mb-2">Seus dados de acesso:</h4>
                <p class="text-primary-700">
                    <strong>Email:</strong> {{ $pedido->membro->email }}<br>
                    <strong>Senha temporária:</strong> Os últimos 6 dígitos do seu telefone
                </p>
                <p class="text-sm text-primary-600 mt-2">Recomendamos alterar sua senha após o primeiro acesso.</p>
            </div>
            
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 shadow-lg shadow-primary-500/25 transition-all">
                <span class="material-icons-round">login</span>
                Acessar Minha Conta
            </a>
        </div>
    </div>
</div>
@endsection
