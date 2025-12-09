@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-500">Visão geral do sistema</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Membros Ativos</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['membros_ativos'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                <span class="material-icons-round text-green-600">people</span>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Pedidos Pendentes</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['pedidos_pendentes'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center">
                <span class="material-icons-round text-yellow-600">pending</span>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Conteúdos</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['ebooks'] + $stats['audiobooks'] + $stats['obras'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                <span class="material-icons-round text-blue-600">library_books</span>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Receita Total</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">R$ {{ number_format($stats['receita_total'], 2, ',', '.') }}</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center">
                <span class="material-icons-round text-primary-600">payments</span>
            </div>
        </div>
    </div>
</div>

<!-- Tables Grid -->
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Últimos Pedidos -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Últimos Pedidos</h3>
            <a href="{{ route('admin.pedidos.index') }}" class="text-sm text-primary-600 hover:underline">Ver todos</a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($ultimosPedidos as $pedido)
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">{{ $pedido->membro?->nome ?? 'Cliente' }}</p>
                    <p class="text-sm text-gray-500">{{ $pedido->plano?->nome }}</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">R$ {{ number_format($pedido->valor_total ?? 0, 2, ',', '.') }}</p>
                    @if($pedido->status_pagamento === 'pago')
                    <span class="text-xs text-green-600">Pago</span>
                    @else
                    <span class="text-xs text-yellow-600">Pendente</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-gray-500">Nenhum pedido ainda.</div>
            @endforelse
        </div>
    </div>

    <!-- Últimos Membros -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Últimos Membros</h3>
            <a href="{{ route('admin.membros.index') }}" class="text-sm text-primary-600 hover:underline">Ver todos</a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($ultimosMembros as $membro)
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($membro->nome) }}&background=2d6a4f&color=fff" class="w-10 h-10 rounded-full">
                    <div>
                        <p class="font-medium text-gray-900">{{ $membro->nome }}</p>
                        <p class="text-sm text-gray-500">{{ $membro->email }}</p>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $membro->status === 'ativo' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ ucfirst($membro->status) }}
                </span>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-gray-500">Nenhum membro ainda.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
