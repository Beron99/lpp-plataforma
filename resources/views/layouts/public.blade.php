<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Memórias em Tela') }} - Arte que Transforma</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        [x-cloak] { display: none !important; }
        .font-display { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="font-sans antialiased text-dark-900 bg-white">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-gray-100" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <a href="{{ route('landing') }}" class="flex items-center gap-2 group">
                        <span class="material-icons-round text-3xl text-primary-600 group-hover:rotate-12 transition-transform duration-300">palette</span>
                        <span class="font-display text-xl font-bold text-dark-800">Memórias em Tela</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-8">
                        <a href="#sobre" class="text-sm font-medium text-dark-600 hover:text-primary-600 transition-colors">Sobre</a>
                        <a href="#pacotes" class="text-sm font-medium text-dark-600 hover:text-primary-600 transition-colors">Pacotes</a>
                        <a href="#faq" class="text-sm font-medium text-dark-600 hover:text-primary-600 transition-colors">FAQ</a>
                        <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-xl bg-dark-900 text-white font-medium text-sm hover:bg-primary-600 transition-all duration-300 shadow-lg hover:shadow-primary-500/25">
                            Acessar
                        </a>
                    </nav>

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden p-2 rounded-lg hover:bg-gray-100 text-dark-600">
                        <span class="material-icons-round text-2xl">menu</span>
                    </button>
                </div>
            </div>
        </header>

        <main class="flex-grow pt-20">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-dark-900 text-white py-12 border-t border-dark-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                    <div class="flex items-center gap-2">
                        <span class="material-icons-round text-2xl text-accent-400">palette</span>
                        <span class="font-display text-lg font-bold">Memórias em Tela</span>
                    </div>
                    
                    <div class="flex gap-6 text-sm text-gray-400">
                        <a href="#" class="hover:text-white transition-colors">Termos de Uso</a>
                        <a href="#" class="hover:text-white transition-colors">Privacidade</a>
                        <a href="#" class="hover:text-white transition-colors">Contato</a>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-dark-800 text-center text-sm text-gray-500">
                    &copy; {{ date('Y') }} Memórias em Tela. Todos os direitos reservados.
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    <script src="//unpkg.com/alpinejs" defer></script>
    @stack('scripts')
</body>
</html>
