@extends('layouts.app')

@section('content')
<!-- Continue Section -->
@if($progressoEbooks->count() > 0 || $progressoAudiobooks->count() > 0 || $ebooks->count() > 0)
<section class="mb-10">
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-dark-900">Continue...</h2>
        <p class="text-dark-500 text-sm">Retome de onde parou</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($progressoEbooks as $progresso)
        <!-- Ebook em progresso -->
        <div class="bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl p-4 text-white relative overflow-hidden">
            <div class="absolute top-3 right-3">
                <button class="text-white/80 hover:text-white">
                    <span class="material-icons-round">favorite_border</span>
                </button>
            </div>
            <span class="absolute top-3 left-3 px-2 py-0.5 bg-primary-400 rounded text-xs font-medium">Ebook</span>
            
            <div class="flex gap-4 mt-6">
                <img src="{{ $progresso->ebook->capa }}" class="w-24 h-32 object-cover rounded-lg shadow-lg" alt="{{ $progresso->ebook->titulo }}">
                <div class="flex-1">
                    <p class="text-xs text-white/70">Ebook: {{ $progresso->ebook->titulo }}</p>
                    <h3 class="font-bold text-lg leading-tight mb-2">Capítulo {{ $progresso->capitulo_atual ?? 1 }}</h3>
                    <p class="text-xs text-white/80 line-clamp-2 mb-3">{{ Str::limit($progresso->ebook->descricao, 60) }}</p>
                    <div class="flex items-center gap-3 text-xs text-white/70">
                        <span>{{ $progresso->ebook->paginas ?? 200 }} Páginas</span>
                        <span>• {{ round($progresso->percentual) }}% concluído</span>
                    </div>
                </div>
            </div>
            
            <!-- Progress bar -->
            <div class="mt-4 h-1.5 bg-white/20 rounded-full overflow-hidden">
                <div class="h-full bg-accent-400 rounded-full" style="width: {{ $progresso->percentual }}%"></div>
            </div>
            
            <a href="{{ route('member.ebooks.player', $progresso->ebook->id) }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-white text-primary-700 rounded-full text-sm font-medium hover:bg-accent-400 transition-colors">
                <span class="material-icons-round text-sm">play_circle</span>
                Continuar leitura...
            </a>
        </div>
        @empty
        @if($ebooks->first())
        <!-- Sugestão de primeiro ebook -->
        <div class="bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl p-4 text-white relative overflow-hidden">
            <span class="absolute top-3 left-3 px-2 py-0.5 bg-accent-400 text-dark-900 rounded text-xs font-medium">Comece agora</span>
            
            <div class="flex gap-4 mt-6">
                <img src="{{ $ebooks->first()->capa }}" class="w-24 h-32 object-cover rounded-lg shadow-lg" alt="{{ $ebooks->first()->titulo }}">
                <div class="flex-1">
                    <p class="text-xs text-white/70">Ebook: {{ $ebooks->first()->titulo }}</p>
                    <h3 class="font-bold text-lg leading-tight mb-2">Capítulo 1</h3>
                    <p class="text-xs text-white/80 line-clamp-2 mb-3">{{ Str::limit($ebooks->first()->descricao, 60) }}</p>
                    <div class="flex items-center gap-3 text-xs text-white/70">
                        <span>{{ $ebooks->first()->paginas ?? 200 }} Páginas</span>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('member.ebooks.player', $ebooks->first()->id) }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-white text-primary-700 rounded-full text-sm font-medium hover:bg-accent-400 transition-colors">
                <span class="material-icons-round text-sm">play_circle</span>
                Começar leitura
            </a>
        </div>
        @endif
        @endforelse
        
        @forelse($progressoAudiobooks as $progresso)
        <!-- Audiobook em progresso -->
        <div class="bg-gradient-to-br from-teal-500 to-teal-700 rounded-2xl p-4 text-white relative overflow-hidden">
            <div class="absolute top-3 right-3">
                <button class="text-white/80 hover:text-white">
                    <span class="material-icons-round">favorite_border</span>
                </button>
            </div>
            <span class="absolute top-3 left-3 px-2 py-0.5 bg-teal-400 rounded text-xs font-medium">Audiobook</span>
            
            <div class="flex gap-4 mt-6">
                <img src="{{ $progresso->audiobook->capa }}" class="w-24 h-32 object-cover rounded-lg shadow-lg" alt="{{ $progresso->audiobook->titulo }}">
                <div class="flex-1">
                    <p class="text-xs text-white/70">Audiobook: {{ $progresso->audiobook->titulo }}</p>
                    <h3 class="font-bold text-lg leading-tight mb-2">Capítulo {{ $progresso->capitulo_atual ?? 1 }}</h3>
                    <p class="text-xs text-white/80 line-clamp-2 mb-3">{{ Str::limit($progresso->audiobook->descricao, 60) }}</p>
                    <div class="flex items-center gap-3 text-xs text-white/70">
                        <span>{{ $progresso->audiobook->duracao ?? '2h 30m' }}</span>
                        <span>• {{ round($progresso->percentual) }}% ouvido</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 h-1.5 bg-white/20 rounded-full overflow-hidden">
                <div class="h-full bg-accent-400 rounded-full" style="width: {{ $progresso->percentual }}%"></div>
            </div>
            
            <a href="{{ route('member.audiobooks.player', $progresso->audiobook->id) }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-white text-teal-700 rounded-full text-sm font-medium hover:bg-accent-400 transition-colors">
                <span class="material-icons-round text-sm">play_circle</span>
                Continuar audiobook...
            </a>
        </div>
        @empty
        @if($audiobooks->first())
        <!-- Sugestão de primeiro audiobook -->
        <div class="bg-gradient-to-br from-teal-500 to-teal-700 rounded-2xl p-4 text-white relative overflow-hidden">
            <span class="absolute top-3 left-3 px-2 py-0.5 bg-accent-400 text-dark-900 rounded text-xs font-medium">Comece agora</span>
            
            <div class="flex gap-4 mt-6">
                <img src="{{ $audiobooks->first()->capa }}" class="w-24 h-32 object-cover rounded-lg shadow-lg" alt="{{ $audiobooks->first()->titulo }}">
                <div class="flex-1">
                    <p class="text-xs text-white/70">Audiobook: {{ $audiobooks->first()->titulo }}</p>
                    <h3 class="font-bold text-lg leading-tight mb-2">Capítulo 1</h3>
                    <p class="text-xs text-white/80 line-clamp-2 mb-3">{{ Str::limit($audiobooks->first()->descricao, 60) }}</p>
                    <div class="flex items-center gap-3 text-xs text-white/70">
                        <span>{{ $audiobooks->first()->duracao ?? '2h 30m' }}</span>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('member.audiobooks.player', $audiobooks->first()->id) }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-white text-teal-700 rounded-full text-sm font-medium hover:bg-accent-400 transition-colors">
                <span class="material-icons-round text-sm">play_circle</span>
                Começar audiobook
            </a>
        </div>
        @endif
        @endforelse
    </div>
</section>
@endif

<!-- Ebooks Section -->
<section class="mb-10">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-2xl font-bold text-dark-900">Ebooks</h2>
            <p class="text-dark-500 text-sm">Complete sua coleção</p>
        </div>
        <a href="{{ route('member.ebooks.index') }}" class="text-primary-600 hover:underline text-sm font-medium flex items-center gap-1">
            Ver todos <span class="material-icons-round text-sm">arrow_forward</span>
        </a>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @foreach($ebooks as $index => $ebook)
        @if($index == 0)
        <!-- Featured Ebook Card -->
        <div class="bg-gradient-to-br from-primary-600 to-primary-800 rounded-2xl p-5 text-white relative overflow-hidden">
            <div class="absolute top-4 right-4 flex gap-2">
                <button class="text-white/80 hover:text-white">
                    <span class="material-icons-round">favorite_border</span>
                </button>
                <button class="text-white/80 hover:text-white">
                    <span class="material-icons-round">more_horiz</span>
                </button>
            </div>
            <span class="px-2 py-0.5 bg-accent-400 text-dark-900 rounded text-xs font-medium">Novo</span>
            
            <div class="flex gap-4 mt-4">
                <img src="{{ $ebook->capa }}" class="w-28 h-40 object-cover rounded-xl shadow-xl" alt="{{ $ebook->titulo }}">
                <div class="flex-1">
                    <p class="text-xs text-white/60 mb-1">{{ $ebook->autor }}</p>
                    <h3 class="font-bold text-xl leading-tight mb-2">{{ $ebook->titulo }}</h3>
                    <p class="text-sm text-white/80 line-clamp-3 mb-3">{{ Str::limit($ebook->descricao, 100) }}</p>
                    
                    <div class="flex items-center gap-1 mb-2">
                        @for($i = 0; $i < 5; $i++)
                        <span class="material-icons-round text-accent-400 text-lg">{{ $i < 4 ? 'star' : 'star_half' }}</span>
                        @endfor
                        <span class="text-sm ml-1">4.0</span>
                    </div>
                    
                    <div class="flex items-center gap-4 text-xs text-white/70 mb-3">
                        <span>{{ $ebook->paginas ?? 200 }} Páginas</span>
                        <span>12 Capítulos</span>
                    </div>
                    
                    <a href="{{ route('member.ebooks.show', $ebook->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-accent-400 text-dark-900 rounded-full text-sm font-medium hover:bg-accent-300 transition-colors">
                        <span class="material-icons-round text-sm">visibility</span>
                        Ver Detalhes do Ebook
                    </a>
                </div>
            </div>
        </div>
        @else
        <!-- Small Ebook Card -->
        <a href="{{ route('member.ebooks.show', $ebook->id) }}" class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all group">
            <div class="relative h-40">
                <img src="{{ $ebook->capa }}" class="w-full h-full object-cover" alt="{{ $ebook->titulo }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-4">
                    <div>
                        <span class="text-xs text-white/80">{{ $ebook->autor }}</span>
                        <h4 class="font-bold text-white">{{ $ebook->titulo }}</h4>
                    </div>
                </div>
                <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                    <span class="material-icons-round text-white text-3xl drop-shadow-lg">menu_book</span>
                </div>
            </div>
            <div class="p-4">
                <p class="text-sm text-dark-600 line-clamp-2">{{ Str::limit($ebook->descricao, 80) }}</p>
                <div class="flex items-center gap-1 mt-2">
                    @for($i = 0; $i < 5; $i++)
                    <span class="material-icons-round text-accent-500 text-sm">{{ $i < 4 ? 'star' : 'star_half' }}</span>
                    @endfor
                </div>
            </div>
        </a>
        @endif
        @endforeach
    </div>
</section>

<!-- Audiobooks Section -->
<section class="mb-10">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-2xl font-bold text-dark-900">Audiobooks</h2>
            <p class="text-dark-500 text-sm">Complete sua coleção</p>
        </div>
        <a href="{{ route('member.audiobooks.index') }}" class="text-primary-600 hover:underline text-sm font-medium flex items-center gap-1">
            Ver todos <span class="material-icons-round text-sm">arrow_forward</span>
        </a>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @foreach($audiobooks as $index => $audiobook)
        @if($index == 0)
        <!-- Featured Audiobook Card -->
        <div class="bg-gradient-to-br from-teal-600 to-teal-800 rounded-2xl p-5 text-white relative overflow-hidden">
            <div class="absolute top-4 right-4 flex gap-2">
                <button class="text-white/80 hover:text-white">
                    <span class="material-icons-round">favorite_border</span>
                </button>
                <button class="text-white/80 hover:text-white">
                    <span class="material-icons-round">more_horiz</span>
                </button>
            </div>
            
            <div class="flex gap-4 mt-4">
                <div class="relative">
                    <img src="{{ $audiobook->capa }}" class="w-28 h-40 object-cover rounded-xl shadow-xl" alt="{{ $audiobook->titulo }}">
                    <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-accent-400 rounded-full flex items-center justify-center shadow-lg">
                        <span class="material-icons-round text-dark-900">play_arrow</span>
                    </div>
                </div>
                <div class="flex-1">
                    <p class="text-xs text-white/60 mb-1">{{ $audiobook->autor }}</p>
                    <h3 class="font-bold text-xl leading-tight mb-2">{{ $audiobook->titulo }}</h3>
                    <p class="text-sm text-white/80 line-clamp-3 mb-3">{{ Str::limit($audiobook->descricao, 100) }}</p>
                    
                    <div class="flex items-center gap-1 mb-2">
                        @for($i = 0; $i < 5; $i++)
                        <span class="material-icons-round text-accent-400 text-lg">{{ $i < 4 ? 'star' : 'star_half' }}</span>
                        @endfor
                        <span class="text-sm ml-1">4.0</span>
                    </div>
                    
                    <div class="flex items-center gap-4 text-xs text-white/70 mb-3">
                        <span>{{ $audiobook->duracao ?? '2h 30m' }}</span>
                        <span>8 Capítulos</span>
                    </div>
                    
                    <a href="{{ route('member.audiobooks.show', $audiobook->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-accent-400 text-dark-900 rounded-full text-sm font-medium hover:bg-accent-300 transition-colors">
                        <span class="material-icons-round text-sm">headphones</span>
                        Ver Detalhes do Audiobook
                    </a>
                </div>
            </div>
        </div>
        @else
        <!-- Small Audiobook Card -->
        <a href="{{ route('member.audiobooks.show', $audiobook->id) }}" class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all group">
            <div class="relative h-40">
                <img src="{{ $audiobook->capa }}" class="w-full h-full object-cover" alt="{{ $audiobook->titulo }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-4">
                    <div>
                        <span class="text-xs text-white/80">{{ $audiobook->autor }}</span>
                        <h4 class="font-bold text-white">{{ $audiobook->titulo }}</h4>
                    </div>
                </div>
                <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                    <span class="material-icons-round text-white text-3xl drop-shadow-lg">headphones</span>
                </div>
                <!-- Play button -->
                <div class="absolute bottom-3 right-3">
                    <div class="w-10 h-10 bg-accent-400 rounded-full flex items-center justify-center shadow-lg">
                        <span class="material-icons-round text-dark-900">play_arrow</span>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <p class="text-sm text-dark-600 line-clamp-2">{{ Str::limit($audiobook->descricao, 80) }}</p>
                <div class="flex items-center justify-between mt-2">
                    <div class="flex items-center gap-1">
                        @for($i = 0; $i < 5; $i++)
                        <span class="material-icons-round text-accent-500 text-sm">{{ $i < 4 ? 'star' : 'star_half' }}</span>
                        @endfor
                    </div>
                    <span class="text-xs text-dark-500">{{ $audiobook->duracao }}</span>
                </div>
            </div>
        </a>
        @endif
        @endforeach
    </div>
</section>

<!-- Memórias em Tela Section -->
@if($obras->count() > 0)
<section class="mb-10">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-2xl font-bold text-dark-900">Memórias em Tela</h2>
            <p class="text-dark-500 text-sm">Complete sua coleção</p>
        </div>
        <a href="#" class="text-primary-600 hover:underline text-sm font-medium flex items-center gap-1">
            Ver todos <span class="material-icons-round text-sm">arrow_forward</span>
        </a>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- Featured Memoria Card -->
        <div class="col-span-2 bg-gradient-to-br from-amber-500 to-amber-700 rounded-2xl p-5 text-white relative overflow-hidden">
            <div class="flex gap-4">
                <div class="w-24 h-32 bg-white/20 rounded-xl flex items-center justify-center overflow-hidden">
                    @if($obras->first())
                    <img src="{{ $obras->first()->imagem }}" class="w-full h-full object-cover" alt="">
                    @else
                    <span class="material-icons-round text-4xl text-white/60">photo_library</span>
                    @endif
                </div>
                <div class="flex-1">
                    <p class="text-xs text-white/60 mb-1">Confira todas as</p>
                    <h3 class="font-bold text-xl leading-tight mb-2">Memórias em Tela</h3>
                    <p class="text-sm text-white/80 line-clamp-3 mb-3">Explore as maiores obras da arte mundial...</p>
                    
                    <div class="flex items-center gap-1 mb-2">
                        @for($i = 0; $i < 5; $i++)
                        <span class="material-icons-round text-accent-400 text-lg">{{ $i < 4 ? 'star' : 'star_half' }}</span>
                        @endfor
                        <span class="text-sm ml-1">4.0</span>
                    </div>
                    
                    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-accent-400 text-dark-900 rounded-full text-sm font-medium hover:bg-accent-300 transition-colors">
                        <span class="material-icons-round text-sm">visibility</span>
                        Ver tudo
                    </a>
                </div>
            </div>
        </div>
        
        @foreach($obras->skip(1)->take(4) as $obra)
        <a href="#" class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all group">
            <img src="{{ $obra->imagem }}" class="w-full h-40 object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $obra->titulo }}">
            <div class="p-3">
                <h4 class="font-medium text-dark-900 text-sm truncate">{{ $obra->titulo }}</h4>
                <p class="text-xs text-dark-500">{{ $obra->artista }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif

<!-- Dicas e Curiosidades Section -->
<section class="mb-10">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-2xl font-bold text-dark-900">Dicas e Curiosidades</h2>
            <p class="text-dark-500 text-sm">Complete sua coleção</p>
        </div>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @for($i = 0; $i < 5; $i++)
        <a href="#" class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all group">
            <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?w=400" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300" alt="">
            <div class="p-3">
                <h4 class="font-medium text-dark-900 text-xs line-clamp-3">Museu Afro Brasil Emanuel Araújo anuncia Flávia Martins como nova diretora executiva</h4>
            </div>
        </a>
        @endfor
        
        <!-- Featured Dica Card -->
        <div class="bg-gradient-to-br from-amber-600 to-amber-800 rounded-2xl p-4 text-white relative overflow-hidden">
            <div class="absolute top-3 right-3 flex gap-2">
                <button class="text-white/80 hover:text-white">
                    <span class="material-icons-round text-sm">favorite_border</span>
                </button>
            </div>
            
            <p class="text-xs text-white/60 mb-1">Destaque Geral</p>
            <h3 class="font-bold text-lg leading-tight mb-2">Dicas e Curiosidades</h3>
            <p class="text-xs text-white/80 line-clamp-3 mb-3">Descubra fatos interessantes sobre arte e cultura...</p>
            
            <div class="flex items-center gap-1 mb-3">
                @for($i = 0; $i < 5; $i++)
                <span class="material-icons-round text-accent-400 text-sm">{{ $i < 4 ? 'star' : 'star_half' }}</span>
                @endfor
                <span class="text-xs ml-1">4.0</span>
            </div>
            
            <a href="#" class="inline-flex items-center gap-2 px-3 py-1.5 bg-accent-400 text-dark-900 rounded-full text-xs font-medium">
                Ver todos
            </a>
        </div>
    </div>
</section>
@endsection
