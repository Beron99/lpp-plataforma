@extends('layouts.app')

@section('content')
<div class="py-8 grid lg:grid-cols-3 gap-8">
    <!-- Cover & Actions -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sticky top-24">
            <div class="aspect-[2/3] rounded-xl overflow-hidden shadow-lg mb-6">
                <img src="{{ $ebook->capa }}" alt="{{ $ebook->titulo }}" class="w-full h-full object-cover">
            </div>
            
            <a href="{{ route('member.ebooks.player', $ebook->id) }}" class="block w-full py-4 text-center font-bold rounded-xl bg-primary-600 text-white hover:bg-primary-700 shadow-lg shadow-primary-500/25 transition-all mb-4">
                <span class="material-icons-round align-middle mr-2">menu_book</span>
                Ler Agora
            </a>
            
            <div class="grid grid-cols-2 gap-4 text-center">
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="block text-2xl font-bold text-dark-900">{{ $ebook->paginas }}</span>
                    <span class="text-xs text-dark-500 uppercase tracking-wider">Páginas</span>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="block text-2xl font-bold text-dark-900">{{ $ebook->avaliacao }}</span>
                    <span class="text-xs text-dark-500 uppercase tracking-wider">Avaliação</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Details -->
    <div class="lg:col-span-2">
        <h1 class="font-display text-4xl font-bold text-dark-900 mb-2">{{ $ebook->titulo }}</h1>
        <p class="text-xl text-dark-500 mb-6">{{ $ebook->autor }}</p>

        <div class="prose prose-lg text-dark-600 mb-12">
            <h3 class="font-bold text-dark-900">Sinopse</h3>
            <p>{{ $ebook->descricao }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-display text-xl font-bold mb-6">Capítulos</h3>
            <div class="space-y-2">
                @foreach($ebook->capitulos as $capitulo)
                <div class="flex items-center justify-between p-4 hover:bg-slate-50 rounded-xl transition-colors cursor-pointer group">
                    <div class="flex items-center gap-4">
                        <span class="w-8 h-8 rounded-full bg-slate-100 text-dark-500 flex items-center justify-center font-bold text-sm group-hover:bg-primary-100 group-hover:text-primary-600 transition-colors">
                            {{ $capitulo->numero }}
                        </span>
                        <span class="font-medium text-dark-700 group-hover:text-primary-600 transition-colors">{{ $capitulo->titulo }}</span>
                    </div>
                    <span class="text-sm text-dark-400">{{ $capitulo->paginas }} págs</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
