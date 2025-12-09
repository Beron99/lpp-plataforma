@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.membros.index') }}" class="text-gray-500 hover:text-gray-900">
            <span class="material-icons-round">arrow_back</span>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Editar Membro</h1>
    </div>

    <form action="{{ route('admin.membros.update', $membro->id) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo</label>
            <input type="text" name="nome" value="{{ $membro->nome }}" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ $membro->email }}" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                <input type="text" name="telefone" value="{{ $membro->telefone }}" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Plano</label>
                <select name="plano_id" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                    @foreach($planos as $plano)
                    <option value="{{ $plano->id }}" {{ $membro->plano_id == $plano->id ? 'selected' : '' }}>{{ $plano->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                    <option value="ativo" {{ $membro->status == 'ativo' ? 'selected' : '' }}>Ativo</option>
                    <option value="pendente" {{ $membro->status == 'pendente' ? 'selected' : '' }}>Pendente</option>
                    <option value="inativo" {{ $membro->status == 'inativo' ? 'selected' : '' }}>Inativo</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nova Senha (deixe em branco para manter)</label>
            <input type="password" name="senha" minlength="6" class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
        </div>
        
        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('admin.membros.index') }}" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">Cancelar</a>
            <button type="submit" class="px-6 py-2 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 shadow-lg shadow-primary-500/20 transition-all">
                Atualizar
            </button>
        </div>
    </form>
</div>
@endsection
