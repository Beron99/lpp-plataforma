@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.pedidos.index') }}" class="text-gray-500 hover:text-gray-900">
            <span class="material-icons-round">arrow_back</span>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Pedido #{{ $pedido->id }}</h1>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4">Informações do Cliente</h3>
            <dl class="space-y-3">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Nome:</dt>
                    <dd class="font-medium text-gray-900">{{ $pedido->membro?->nome ?? $pedido->nome_cliente }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Email:</dt>
                    <dd class="font-medium text-gray-900">{{ $pedido->membro?->email ?? $pedido->email_cliente }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Telefone:</dt>
                    <dd class="font-medium text-gray-900">{{ $pedido->membro?->telefone ?? $pedido->telefone_cliente }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4">Detalhes do Pedido</h3>
            <dl class="space-y-3">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Plano:</dt>
                    <dd class="font-medium text-gray-900">{{ $pedido->plano?->nome }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Valor:</dt>
                    <dd class="font-bold text-gray-900">R$ {{ number_format($pedido->valor_total ?? 0, 2, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Data:</dt>
                    <dd class="font-medium text-gray-900">{{ $pedido->created_at?->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        @if($pedido->endereco_cep)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 lg:col-span-2">
            <h3 class="font-bold text-gray-800 mb-4">Endereço de Entrega</h3>
            <p class="text-gray-700">
                {{ $pedido->endereco_rua }}, {{ $pedido->endereco_numero }}<br>
                {{ $pedido->endereco_bairro }} - {{ $pedido->endereco_cidade }}/{{ $pedido->endereco_estado }}<br>
                CEP: {{ $pedido->endereco_cep }}
            </p>
            @if($pedido->codigo_rastreio)
            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                <span class="font-medium text-blue-800">Código de Rastreio:</span>
                <span class="text-blue-900">{{ $pedido->codigo_rastreio }}</span>
            </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
