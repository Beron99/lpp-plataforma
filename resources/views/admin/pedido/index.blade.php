@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Gerenciar Pedidos</h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold">
            <tr>
                <th class="px-6 py-4">#</th>
                <th class="px-6 py-4">Cliente</th>
                <th class="px-6 py-4">Plano</th>
                <th class="px-6 py-4">Valor</th>
                <th class="px-6 py-4">Pagamento</th>
                <th class="px-6 py-4">Entrega</th>
                <th class="px-6 py-4">Data</th>
                <th class="px-6 py-4 text-right">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($pedidos as $pedido)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4 font-medium text-gray-900">#{{ $pedido->id }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $pedido->membro?->nome ?? $pedido->nome_cliente }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $pedido->plano?->nome ?? '-' }}</td>
                <td class="px-6 py-4 font-medium text-gray-900">R$ {{ number_format($pedido->valor_total ?? 0, 2, ',', '.') }}</td>
                <td class="px-6 py-4">
                    @if($pedido->status_pagamento === 'pago')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Pago</span>
                    @elseif($pedido->status_pagamento === 'pendente')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pendente</span>
                    @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">{{ ucfirst($pedido->status_pagamento) }}</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($pedido->status_entrega === 'entregue')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Entregue</span>
                    @elseif($pedido->status_entrega === 'enviado')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Enviado</span>
                    @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">{{ ucfirst($pedido->status_entrega ?? 'N/A') }}</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600 text-sm">{{ $pedido->created_at?->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.pedidos.show', $pedido->id) }}" class="p-2 text-gray-400 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors">
                            <span class="material-icons-round">visibility</span>
                        </a>
                        <a href="{{ route('admin.pedidos.edit', $pedido->id) }}" class="p-2 text-gray-400 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors">
                            <span class="material-icons-round">edit</span>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-12 text-center text-gray-500">Nenhum pedido encontrado.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-100">{{ $pedidos->links() }}</div>
</div>
@endsection
