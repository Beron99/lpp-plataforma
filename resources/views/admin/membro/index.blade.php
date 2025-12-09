@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Gerenciar Membros</h1>
    <a href="{{ route('admin.membros.create') }}" class="flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors shadow-sm">
        <span class="material-icons-round text-lg">add</span>
        Novo Membro
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold">
            <tr>
                <th class="px-6 py-4">Nome</th>
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4">Plano</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Data</th>
                <th class="px-6 py-4 text-right">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($membros as $membro)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4 font-medium text-gray-900">{{ $membro->nome }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $membro->email }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $membro->plano->nome ?? '-' }}</td>
                <td class="px-6 py-4">
                    @if($membro->status === 'ativo')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Ativo</span>
                    @elseif($membro->status === 'pendente')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pendente</span>
                    @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inativo</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600 text-sm">{{ $membro->created_at?->format('d/m/Y') }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.membros.edit', $membro->id) }}" class="p-2 text-gray-400 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors">
                            <span class="material-icons-round">edit</span>
                        </a>
                        <form action="{{ route('admin.membros.destroy', $membro->id) }}" method="POST" onsubmit="return confirm('Tem certeza?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                                <span class="material-icons-round">delete</span>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-500">Nenhum membro cadastrado.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-100">{{ $membros->links() }}</div>
</div>
@endsection
