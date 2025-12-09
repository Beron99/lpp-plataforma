<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - {{ config('app.name', 'LPP') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style> [x-cloak] { display: none !important; } </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50">
    <div class="min-h-screen flex" x-data="{ sidebarOpen: true }">
        <!-- Sidebar -->
        <aside class="bg-white w-64 border-r border-gray-200 fixed h-full transition-all duration-300 z-30" 
               :class="{ '-ml-64': !sidebarOpen }">
            <div class="h-16 flex items-center justify-center border-b border-gray-200 px-6">
                <span class="text-xl font-bold text-primary-600 tracking-tight">LPP Admin</span>
            </div>

            <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-4rem)]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 text-gray-700 hover:text-primary-600 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                    <span class="material-icons-round">dashboard</span>
                    Dashboard
                </a>
                
                <div class="pt-4 pb-2">
                    <span class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Conteúdo</span>
                </div>
                
                <a href="{{ route('admin.ebooks.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 text-gray-700 hover:text-primary-600 transition-colors {{ request()->routeIs('admin.ebooks.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                    <span class="material-icons-round">book</span>
                    Ebooks
                </a>
                <a href="{{ route('admin.audiobooks.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 text-gray-700 hover:text-primary-600 transition-colors {{ request()->routeIs('admin.audiobooks.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                    <span class="material-icons-round">headphones</span>
                    Audiobooks
                </a>
                <a href="{{ route('admin.obras.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 text-gray-700 hover:text-primary-600 transition-colors {{ request()->routeIs('admin.obras.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                    <span class="material-icons-round">palette</span>
                    Obras de Arte
                </a>

                <div class="pt-4 pb-2">
                    <span class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Gestão</span>
                </div>

                <a href="{{ route('admin.membros.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 text-gray-700 hover:text-primary-600 transition-colors {{ request()->routeIs('admin.membros.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                    <span class="material-icons-round">people</span>
                    Membros
                </a>
                <a href="{{ route('admin.pedidos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-50 text-gray-700 hover:text-primary-600 transition-colors {{ request()->routeIs('admin.pedidos.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                    <span class="material-icons-round">shopping_bag</span>
                    Pedidos
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col transition-all duration-300" :class="{ 'ml-64': sidebarOpen }">
            <!-- Header -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-20">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-gray-100 text-gray-500">
                    <span class="material-icons-round">menu</span>
                </button>

                <div class="flex items-center gap-4">
                     <span class="text-sm font-medium text-gray-700">Admin User</span>
                     <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-2 text-gray-500 hover:text-red-600 rounded-lg hover:bg-red-50 transition-colors" title="Sair">
                            <span class="material-icons-round">logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-grow p-4 sm:p-6 lg:p-8 overflow-y-auto">
                @if(session('success'))
                    <div class="mb-4 p-4 rounded-lg bg-green-50 text-green-700 border border-green-200 flex items-center gap-2">
                        <span class="material-icons-round">check_circle</span>
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    <script src="//unpkg.com/alpinejs" defer></script>
    @stack('scripts')
</body>
</html>
