@extends('layouts.public')

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-slate-50 py-20 lg:py-32">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-50/50 to-white"></div>
        
        <div class="container mx-auto px-4 relative">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-accent-50 text-accent-700 text-sm font-semibold border border-accent-200">
                        <span class="material-icons-round text-base">auto_awesome</span>
                        Lançamento Exclusivo
                    </div>
                    
                    <h1 class="font-display text-5xl lg:text-7xl font-bold leading-tight text-dark-900">
                        Descubra a Arte que <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-primary-400">Transforma Vidas</span>
                    </h1>
                    
                    <p class="text-lg text-dark-500 leading-relaxed max-w-xl">
                        Uma jornada única através das obras mais impactantes da história da arte.
                        Mergulhe em análises profundas, histórias fascinantes e conexões
                        que vão mudar sua forma de ver o mundo.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#pacotes" class="inline-flex justify-center items-center gap-2 px-8 py-4 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transform hover:-translate-y-1 transition-all duration-200 shadow-lg hover:shadow-primary-500/25">
                            <span class="material-icons-round">shopping_cart</span>
                            Garantir Meu Acesso
                        </a>
                        <a href="#sobre" class="inline-flex justify-center items-center gap-2 px-8 py-4 bg-white text-dark-700 font-semibold rounded-xl border border-gray-200 hover:border-primary-500 hover:text-primary-600 transition-all duration-200">
                            Saiba Mais
                        </a>
                    </div>
                    
                    <div class="flex gap-6 pt-4 text-sm font-medium text-dark-500">
                        <div class="flex items-center gap-2">
                            <span class="material-icons-round text-primary-500">verified</span>
                            Acesso Vitalício
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-icons-round text-primary-500">lock</span>
                            Compra Segura
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-icons-round text-primary-500">support_agent</span>
                            Suporte 24h
                        </div>
                    </div>
                </div>
                
                <!-- Visual Content -->
                <div class="relative lg:h-[600px] flex items-center justify-center">
                    <div class="relative w-full max-w-lg aspect-[3/4]">
                        <!-- Main Frame -->
                        <div class="absolute inset-0 transform hover:scale-105 transition-transform duration-700 z-20">
                            <div class="relative w-full h-full rounded-2xl overflow-hidden shadow-2xl border-4 border-white shadow-primary-500/20">
                                <img src="{{ asset('images/landing/monalisa.png') }}" alt="Mona Lisa" class="w-full h-full object-cover">
                            </div>
                        </div>
                        
                        <!-- Floating Frames -->
                        <div class="absolute -top-12 -right-12 w-48 h-64 transform rotate-12 z-10 animate-bounce" style="animation-duration: 3s;">
                            <div class="w-full h-full rounded-xl overflow-hidden shadow-xl border-4 border-white">
                                <img src="{{ asset('images/landing/starry.png') }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                        
                        <div class="absolute -bottom-8 -left-12 w-56 h-40 transform -rotate-6 z-30 animate-bounce" style="animation-duration: 4s;">
                            <div class="w-full h-full rounded-xl overflow-hidden shadow-xl border-4 border-white">
                                <img src="{{ asset('images/landing/wave.png') }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sobre Section -->
    <section id="sobre" class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-primary-600 font-semibold tracking-wider uppercase text-sm">O que você vai receber</span>
                <h2 class="font-display text-4xl lg:text-5xl font-bold mt-3 mb-6">Uma Experiência <span class="text-primary-600">Completa</span></h2>
                <p class="text-dark-500 text-lg">Conteúdo exclusivo para transformar sua relação com a arte</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach([
                    ['icon' => 'menu_book', 'title' => 'Ebook Completo', 'desc' => 'Mais de 200 páginas com análises detalhadas das obras mais importantes.'],
                    ['icon' => 'headphones', 'title' => 'Audiobook Narrado', 'desc' => '27 horas de narração profissional para você ouvir onde quiser.'],
                    ['icon' => 'auto_stories', 'title' => 'Livro Físico', 'desc' => 'Edição premium com capa dura e impressão de alta qualidade.'],
                    ['icon' => 'card_giftcard', 'title' => 'Brinde Especial', 'desc' => 'Escapulário exclusivo como símbolo da sua jornada artística.']
                ] as $item)
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-14 h-14 rounded-xl bg-primary-100 text-primary-600 flex items-center justify-center mb-6 group-hover:bg-primary-600 group-hover:text-white transition-colors duration-300">
                        <span class="material-icons-round text-3xl">{{ $item['icon'] }}</span>
                    </div>
                    <h3 class="font-display text-xl font-bold mb-3 text-dark-800">{{ $item['title'] }}</h3>
                    <p class="text-dark-500 leading-relaxed">{{ $item['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pacotes Section -->
    <section id="pacotes" class="py-24 bg-slate-50">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-primary-600 font-semibold tracking-wider uppercase text-sm">Escolha seu pacote</span>
                <h2 class="font-display text-4xl lg:text-5xl font-bold mt-3 mb-6">Invista na sua <span class="text-primary-600">Transformação</span></h2>
                <p class="text-dark-500 text-lg">Duas opções pensadas para diferentes necessidades</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- Pacote Digital -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-200 hover:shadow-xl transition-all duration-300 relative overflow-hidden">
                    <div class="mb-8">
                        <span class="inline-block px-4 py-1.5 rounded-full bg-slate-100 text-dark-600 text-sm font-semibold mb-4">Digital</span>
                        <h3 class="font-display text-3xl font-bold mb-2">Pacote Digital</h3>
                        <p class="text-dark-400">Acesso completo ao conteúdo digital</p>
                    </div>
                    
                    <div class="flex items-baseline mb-8">
                        <span class="text-2xl text-dark-400 font-medium">R$</span>
                        <span class="text-5xl font-bold text-dark-900 mx-1">45</span>
                        <span class="text-xl text-dark-400">,00</span>
                    </div>

                    <ul class="space-y-4 mb-8">
                        @foreach(['Ebook Completo (PDF + EPUB)', 'Audiobook Narrado (27h)', 'Acesso Vitalício', 'Atualizações Gratuitas'] as $feature)
                        <li class="flex items-center gap-3 text-dark-600">
                            <span class="material-icons-round text-primary-500 text-xl">check_circle</span>
                            {{ $feature }}
                        </li>
                        @endforeach
                        @foreach(['Livro Físico', 'Escapulário de Brinde'] as $disabled)
                        <li class="flex items-center gap-3 text-gray-300">
                            <span class="material-icons-round text-xl">remove_circle_outline</span>
                            {{ $disabled }}
                        </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('checkout', 2) }}" class="block w-full py-4 text-center font-bold rounded-xl bg-slate-100 text-dark-700 hover:bg-dark-900 hover:text-white transition-all duration-300">
                        Comprar Agora
                    </a>
                </div>

                <!-- Pacote Premium -->
                <div class="bg-dark-900 rounded-3xl p-8 shadow-2xl relative overflow-hidden transform md:-translate-y-4 border border-dark-700">
                    <div class="absolute top-0 right-0 bg-accent-400 text-dark-900 text-xs font-bold px-4 py-1.5 rounded-bl-xl uppercase tracking-wider">
                        Mais Vendido
                    </div>
                    
                    <div class="mb-8">
                        <span class="inline-block px-4 py-1.5 rounded-full bg-primary-600/20 text-primary-400 text-sm font-semibold mb-4 border border-primary-600/30">Premium</span>
                        <h3 class="font-display text-3xl font-bold mb-2 text-white">Pacote Premium</h3>
                        <p class="text-gray-400">Experiência completa física + digital</p>
                    </div>
                    
                    <div class="flex items-baseline mb-8 text-white">
                        <span class="text-2xl text-gray-400 font-medium">R$</span>
                        <span class="text-5xl font-bold mx-1">79</span>
                        <span class="text-xl text-gray-400">,00</span>
                        <span class="ml-2 text-sm text-gray-400">+ frete</span>
                    </div>

                    <ul class="space-y-4 mb-8">
                        @foreach(['Ebook Completo (PDF + EPUB)', 'Audiobook Narrado (27h)', 'Acesso Vitalício', 'Atualizações Gratuitas'] as $feature)
                        <li class="flex items-center gap-3 text-gray-200">
                            <span class="material-icons-round text-primary-400 text-xl">check_circle</span>
                            {{ $feature }}
                        </li>
                        @endforeach
                        <li class="flex items-center gap-3 text-white font-semibold">
                            <span class="material-icons-round text-accent-400 text-xl">check_circle</span>
                            Livro Físico Premium
                        </li>
                        <li class="flex items-center gap-3 text-white font-semibold">
                            <span class="material-icons-round text-accent-400 text-xl">check_circle</span>
                            🎁 Escapulário de Brinde
                        </li>
                    </ul>

                    <a href="{{ route('checkout', 1) }}" class="block w-full py-4 text-center font-bold rounded-xl bg-gradient-to-r from-primary-500 to-primary-600 text-white hover:from-primary-600 hover:to-primary-700 shadow-lg shadow-primary-900/50 transition-all duration-300 transform hover:-translate-y-0.5">
                        Comprar Agora
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section and Footer are in layout or simple text block -->
@endsection
