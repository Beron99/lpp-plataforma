@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="font-display text-3xl font-bold text-dark-900">Meus Audiobooks</h1>
        <div class="relative">
            <input type="text" placeholder="Buscar audiobook..." class="pl-10 pr-4 py-2 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-primary-500 text-sm w-64">
            <span class="material-icons-round absolute left-3 top-2.5 text-gray-400 text-lg">search</span>
        </div>
    </div>

    @if($audiobooks->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($audiobooks as $audio)
        <a href="{{ route('member.audiobooks.show', $audio->id) }}" class="group">
            <div class="aspect-square rounded-xl overflow-hidden shadow-md mb-3 relative">
                <img src="{{ $audio->capa }}" alt="{{ $audio->titulo }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-primary-600 shadow-lg scale-75 group-hover:scale-100 transition-transform duration-300">
                        <span class="material-icons-round text-3xl">play_arrow</span>
                    </div>
                </div>
            </div>
            <h3 class="font-bold text-dark-900 leading-tight mb-1 group-hover:text-primary-600 transition-colors">{{ $audio->titulo }}</h3>
            <p class="text-sm text-dark-500">{{ $audio->autor }}</p>
        </a>
        @endforeach
    </div>
    @else
    <div class="text-center py-20 bg-white rounded-2xl shadow-sm border border-slate-100">
        <span class="material-icons-round text-6xl text-gray-200 mb-4">headphones</span>
        <h3 class="text-xl font-bold text-dark-800 mb-2">Nenhum audiobook encontrado</h3>
        <p class="text-dark-500">Você ainda não possui audiobooks em sua biblioteca.</p>
    </div>
    @endif
</div>
@endsection
