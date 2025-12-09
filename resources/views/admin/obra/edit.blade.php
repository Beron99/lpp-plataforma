@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.obras.index') }}" class="text-gray-500 hover:text-gray-900">
            <span class="material-icons-round">arrow_back</span>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Editar Obra de Arte</h1>
    </div>

    <form action="{{ route('admin.obras.update', $obra->id) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Título da Obra</label>
            <input type="text" name="titulo" value="{{ $obra->titulo }}" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Artista</label>
                <input type="text" name="artista" value="{{ $obra->artista }}" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ano</label>
                <input type="number" name="ano" value="{{ $obra->ano }}" class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Técnica</label>
            <input type="text" name="tecnica" value="{{ $obra->tecnica }}" class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">URL da Imagem</label>
            <input type="url" name="imagem" value="{{ $obra->imagem }}" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
            <textarea name="descricao" rows="4" class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">{{ $obra->descricao }}</textarea>
        </div>
        
        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.obras.index') }}" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">Cancelar</a>
            <button type="submit" class="px-6 py-2 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all">
                Atualizar
            </button>
        </div>
    </form>
</div>
@endsection
