<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Flavora Kitchen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .sidebar-active { background: rgba(255, 255, 255, 0.1); border-left: 4px solid #fff; }
    </style>
</head>
<body class="bg-[#F8FAFC]">
    <div class="flex min-h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#1E293B] text-white transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:inset-0">
            <div class="flex flex-col h-full">
                <div class="p-6">
                    <div class="flex items-center gap-3">
                        <div class="bg-orange-500 p-2 rounded-lg">
                            <i data-lucide="utensils-crossed" class="w-6 h-6 text-white"></i>
                        </div>
                        <h1 class="text-xl font-bold tracking-tight text-white">Flavora <span class="text-orange-500">Admin</span></h1>
                    </div>
                </div>

                <nav class="flex-1 px-4 space-y-1">
                    <a href="/admin" class="flex items-center gap-3 px-4 py-3 rounded-xl transition hover:bg-white/10 @if(request()->is('admin')) sidebar-active @endif">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/admin/categories" class="flex items-center gap-3 px-4 py-3 rounded-xl transition hover:bg-white/10 @if(request()->is('admin/categories')) sidebar-active @endif">
                        <i data-lucide="layers" class="w-5 h-5"></i>
                        <span>Categories</span>
                    </a>
                    <a href="/admin/products" class="flex items-center gap-3 px-4 py-3 rounded-xl transition hover:bg-white/10 @if(request()->is('admin/products')) sidebar-active @endif">
                        <i data-lucide="package" class="w-5 h-5"></i>
                        <span>Products</span>
                    </a>
                    <a href="/admin/orders" class="flex items-center gap-3 px-4 py-3 rounded-xl transition hover:bg-white/10 @if(request()->is('admin/orders')) sidebar-active @endif">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                        <span>Orders</span>
                    </a>
                </nav>

                <div class="p-4 border-t border-white/10">
                    <a href="/" class="flex items-center gap-3 px-4 py-3 rounded-xl transition hover:bg-white/10">
                        <i data-lucide="globe" class="w-5 h-5"></i>
                        <span>Back to Site</span>
                    </a>
                    <form method="POST" action="/logout" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition hover:bg-red-500/20 text-red-400">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between sticky top-0 z-30 font-bold">
                <button id="sidebarToggle" class="lg:hidden p-2 text-gray-500 hover:bg-gray-100 rounded-lg">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                
                <div class="flex items-center gap-4 ml-auto">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name ?? 'Administrator' }}</p>
                        <p class="text-xs text-gray-500 uppercase tracking-tighter">{{ Auth::user()->email ?? 'ADMIN@FLAVORA.COM' }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-black">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-auto p-6 lg:p-10 text-gray-900">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

    <script>
        lucide.createIcons();

        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            sidebarBackdrop.classList.toggle('hidden');
        }

        sidebarToggle.addEventListener('click', toggleSidebar);
        sidebarBackdrop.addEventListener('click', toggleSidebar);
    </script>
</body>
</html>
