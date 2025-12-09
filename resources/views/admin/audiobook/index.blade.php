@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Gerenciar Audiobooks</h1>
    <a href="{{ route('admin.audiobooks.create') }}" class="flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors shadow-sm">
        <span class="material-icons-round text-lg">add</span>
        Novo Audiobook
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold">
            <tr>
                <th class="px-6 py-4">Capa</th>
                <th class="px-6 py-4">Título</th>
                <th class="px-6 py-4">Narrador</th>
                <th class="px-6 py-4">Duração</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-right">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($audiobooks as $audiobook)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4">
                    <img src="{{ $audiobook->capa }}" class="w-12 h-12 object-cover rounded shadow-sm">
                </td>
                <td class="px-6 py-4 font-medium text-gray-900">{{ $audiobook->titulo }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $audiobook->narrador }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $audiobook->duracao }}</td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        {{ $audiobook->status }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.audiobooks.edit', $audiobook->id) }}" class="p-2 text-gray-400 hover:text-primary-600 rounded-lg hover:bg-primary-50 transition-colors">
                            <span class="material-icons-round">edit</span>
                        </a>
                        <form action="{{ route('admin.audiobooks.destroy', $audiobook->id) }}" method="POST" onsubmit="return confirm('Tem certeza?');">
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
                <td colspan="6" class="px-6 py-12 text-center text-gray-500">Nenhum audiobook cadastrado.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-100">{{ $audiobooks->links() }}</div>
</div>
@endsection
