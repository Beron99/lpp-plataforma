<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LPP') }} - Área do Membro</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        .font-display { font-family: 'Playfair Display', serif; }
        .nav-item { @apply flex flex-col items-center gap-1 px-4 py-2 text-white/70 hover:text-white transition-colors cursor-pointer; }
        .nav-item.active { @apply text-white; }
        .nav-item .icon-bg { @apply w-10 h-10 rounded-full flex items-center justify-center bg-white/10; }
        .nav-item.active .icon-bg { @apply bg-accent-400 text-dark-900; }
    </style>
</head>
<body class="font-sans antialiased bg-[#e8ebe9]" x-data="{ mobileMenu: false }">
    
    <!-- Top Header -->
    <header class="bg-primary-600 sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="{{ route('member.home') }}" class="flex items-center gap-2">
                    <span class="text-white font-display text-xl font-bold tracking-wide">LOGOIPSUM</span>
                </a>

                <!-- Search -->
                <div class="hidden md:flex flex-1 max-w-xl mx-8">
                    <div class="relative w-full">
                        <input type="search" placeholder="Buscar..." 
                               class="w-full pl-4 pr-10 py-2 rounded-full bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:bg-white/20 text-sm">
                        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-white/60 hover:text-white">
                            <span class="material-icons-round text-xl">search</span>
                        </button>
                    </div>
                </div>

                <!-- Right Icons -->
                <div class="flex items-center gap-4">
                    <button class="text-white/80 hover:text-white">
                        <span class="material-icons-round">send</span>
                    </button>
                    <button class="text-white/80 hover:text-white relative">
                        <span class="material-icons-round">notifications</span>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-[10px] flex items-center justify-center text-white">3</span>
                    </button>
                    
                    <!-- User Menu -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 text-white">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth('membro')->user()->nome ?? 'User') }}&background=f4d35e&color=1b4332" 
                                 class="w-9 h-9 rounded-full border-2 border-accent-400">
                            <span class="hidden md:inline text-sm font-medium">{{ auth('membro')->user()->nome ?? 'Usuário' }}</span>
                            <span class="material-icons-round text-sm">expand_more</span>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" x-cloak
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 z-50">
                            <a href="#" class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:bg-gray-50">
                                <span class="material-icons-round text-lg">person</span>
                                Meu Perfil
                            </a>
                            <a href="#" class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:bg-gray-50">
                                <span class="material-icons-round text-lg">settings</span>
                                Configurações
                            </a>
                            <hr class="my-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50 w-full">
                                    <span class="material-icons-round text-lg">logout</span>
                                    Sair
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation Bar -->
    <nav class="bg-primary-600 border-t border-white/10 pb-4">
        <div class="container mx-auto px-4">
            <!-- Welcome Text -->
            <div class="text-center py-4">
                <p class="text-white/60 text-sm">Seja muito bem vindo ao...</p>
                <h1 class="font-display text-2xl md:text-3xl font-bold text-white tracking-wide">CLUBE DO LIVRO - KAHWAGE</h1>
            </div>
            
            <!-- Nav Items -->
            <div class="flex justify-center gap-2 md:gap-6 overflow-x-auto pb-2">
                <a href="{{ route('member.home') }}" class="nav-item {{ request()->routeIs('member.home') ? 'active' : '' }}">
                    <div class="icon-bg">
                        <span class="material-icons-round">auto_awesome</span>
                    </div>
                    <span class="text-xs whitespace-nowrap">Bem Vindo</span>
                </a>
                <a href="{{ route('member.ebooks.index') }}" class="nav-item {{ request()->routeIs('member.ebooks.*') ? 'active' : '' }}">
                    <div class="icon-bg">
                        <span class="material-icons-round">menu_book</span>
                    </div>
                    <span class="text-xs whitespace-nowrap">Ebooks</span>
                </a>
                <a href="{{ route('member.audiobooks.index') }}" class="nav-item {{ request()->routeIs('member.audiobooks.*') ? 'active' : '' }}">
                    <div class="icon-bg">
                        <span class="material-icons-round">headphones</span>
                    </div>
                    <span class="text-xs whitespace-nowrap">Audiobooks</span>
                </a>
                <a href="#" class="nav-item">
                    <div class="icon-bg">
                        <span class="material-icons-round">photo_library</span>
                    </div>
                    <span class="text-xs whitespace-nowrap">Memórias em Tela</span>
                </a>
                <a href="#" class="nav-item">
                    <div class="icon-bg">
                        <span class="material-icons-round">tips_and_updates</span>
                    </div>
                    <span class="text-xs whitespace-nowrap">Dicas e Curiosidades</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-800 border border-green-200">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800 border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-primary-600 text-white/60 py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="text-sm">&copy; {{ date('Y') }} Clube do Livro Kahwage. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="//unpkg.com/alpinejs" defer></script>
    @stack('scripts')
</body>
</html>
