@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="font-display text-3xl font-bold text-dark-900">Meus Ebooks</h1>
        <div class="relative">
            <input type="text" placeholder="Buscar ebook..." class="pl-10 pr-4 py-2 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-primary-500 text-sm w-64">
            <span class="material-icons-round absolute left-3 top-2.5 text-gray-400 text-lg">search</span>
        </div>
    </div>

    @if($ebooks->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($ebooks as $ebook)
        <a href="{{ route('member.ebooks.show', $ebook->id) }}" class="group">
            <div class="aspect-[2/3] rounded-xl overflow-hidden shadow-md mb-3 relative">
                <img src="{{ $ebook->capa }}" alt="{{ $ebook->titulo }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors duration-300"></div>
                
                <!-- Progress Bar (Mock) -->
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gray-200">
                    <div class="h-full bg-primary-500" style="width: 30%"></div>
                </div>
            </div>
            <h3 class="font-bold text-dark-900 leading-tight mb-1 group-hover:text-primary-600 transition-colors">{{ $ebook->titulo }}</h3>
            <p class="text-sm text-dark-500">{{ $ebook->autor }}</p>
        </a>
        @endforeach
    </div>
    @else
    <div class="text-center py-20 bg-white rounded-2xl shadow-sm border border-slate-100">
        <span class="material-icons-round text-6xl text-gray-200 mb-4">menu_book</span>
        <h3 class="text-xl font-bold text-dark-800 mb-2">Nenhum ebook encontrado</h3>
        <p class="text-dark-500">Você ainda não possui ebooks em sua biblioteca.</p>
    </div>
    @endif
</div>
@endsection
