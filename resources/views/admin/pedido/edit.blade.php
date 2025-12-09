@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.pedidos.index') }}" class="text-gray-500 hover:text-gray-900">
            <span class="material-icons-round">arrow_back</span>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Atualizar Pedido #{{ $pedido->id }}</h1>
    </div>

    <form action="{{ route('admin.pedidos.update', $pedido->id) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status do Pagamento</label>
                <select name="status_pagamento" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                    <option value="pendente" {{ $pedido->status_pagamento == 'pendente' ? 'selected' : '' }}>Pendente</option>
                    <option value="pago" {{ $pedido->status_pagamento == 'pago' ? 'selected' : '' }}>Pago</option>
                    <option value="cancelado" {{ $pedido->status_pagamento == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                    <option value="reembolsado" {{ $pedido->status_pagamento == 'reembolsado' ? 'selected' : '' }}>Reembolsado</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status da Entrega</label>
                <select name="status_entrega" class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                    <option value="pendente" {{ $pedido->status_entrega == 'pendente' ? 'selected' : '' }}>Pendente</option>
                    <option value="enviado" {{ $pedido->status_entrega == 'enviado' ? 'selected' : '' }}>Enviado</option>
                    <option value="entregue" {{ $pedido->status_entrega == 'entregue' ? 'selected' : '' }}>Entregue</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Código de Rastreio</label>
            <input type="text" name="codigo_rastreio" value="{{ $pedido->codigo_rastreio }}" placeholder="Ex: BR123456789XX" class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
        </div>
        
        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.pedidos.index') }}" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">Cancelar</a>
            <button type="submit" class="px-6 py-2 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all">
                Atualizar Pedido
            </button>
        </div>
    </form>
</div>
@endsection
