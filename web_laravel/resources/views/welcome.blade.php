<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flavora Kitchen - The Art of Digital Dining</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; scroll-behavior: smooth; }
        .hero-gradient { background: linear-gradient(to bottom, rgba(30, 41, 59, 0.4), rgba(30, 41, 59, 1)); }
    </style>
</head>
<body class="bg-gray-50 overflow-x-hidden text-gray-900">
    <!-- Hero Section -->
    <div class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=2000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Background">
            <div class="absolute inset-0 hero-gradient"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center text-white">
            <div class="inline-flex items-center gap-2 px-6 py-2 bg-white/10 backdrop-blur rounded-full border border-white/20 mb-8 animate-bounce">
                <i data-lucide="sparkles" class="w-4 h-4 text-orange-400"></i>
                <span class="text-[10px] font-black tracking-[0.2em] uppercase">Experience Modern Dining</span>
            </div>
            <h1 class="text-6xl md:text-8xl font-black mb-6 leading-[1.1] tracking-tighter uppercase">
                Eat well. <br> <span class="text-orange-500">Digital.</span> <br> Feel good.
            </h1>
            <p class="text-xl md:text-2xl text-slate-300 max-w-3xl mx-auto mb-12 leading-relaxed font-medium">
                Unlock the ultimate comfort of flavor with our masterfully crafted digital menu. Fresh, fast, and delivered with passion.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="/menu" class="group px-10 py-5 bg-orange-500 text-white rounded-2xl font-black text-lg transition-all shadow-2xl shadow-orange-500/40 hover:bg-orange-600 flex items-center gap-3">
                    <span>EXPLORE MENU</span>
                    <i data-lucide="arrow-right" class="w-6 h-6 group-hover:translate-x-1 transition"></i>
                </a>
                <a href="/login" class="px-10 py-5 bg-white/10 backdrop-blur text-white rounded-2xl font-black text-lg transition hover:bg-white/20 border border-white/20">
                    STAFF PORTAL
                </a>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 text-white/50 animate-pulse">
            <i data-lucide="chevron-down" class="w-8 h-8"></i>
        </div>
    </div>

    <!-- Features Section -->
    <section class="py-32 px-6 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-24 font-black">
                <h2 class="text-4xl md:text-6xl font-black text-[#1E293B] mb-6 uppercase tracking-tighter">Why Flavora Kitchen?</h2>
                <div class="h-2 w-24 bg-orange-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="group p-12 bg-gray-50 rounded-[3.5rem] border border-gray-100 transition hover:bg-white hover:shadow-2xl hover:border-orange-100">
                    <div class="w-20 h-20 bg-orange-100 rounded-3xl flex items-center justify-center text-orange-600 mb-8 group-hover:scale-110 transition shadow-lg shadow-orange-100">
                        <i data-lucide="clock" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-2xl font-black text-[#1E293B] mb-4 uppercase tracking-tight">Fast Service</h3>
                    <p class="text-gray-500 leading-relaxed font-medium">From screen to table in record time. Our digital workflow ensures your meal is prepared with speed and precision.</p>
                </div>
                <div class="group p-12 bg-gray-50 rounded-[3.5rem] border border-gray-100 transition hover:bg-white hover:shadow-2xl hover:border-orange-100">
                    <div class="w-20 h-20 bg-blue-100 rounded-3xl flex items-center justify-center text-blue-600 mb-8 group-hover:scale-110 transition shadow-lg shadow-blue-100">
                        <i data-lucide="apple" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-2xl font-black text-[#1E293B] mb-4 uppercase tracking-tight">Fresh Food</h3>
                    <p class="text-gray-500 leading-relaxed font-medium">We source locally and cook globally. Every item on our menu is built with high-quality, sustainable ingredients.</p>
                </div>
                <div class="group p-12 bg-gray-50 rounded-[3.5rem] border border-gray-100 transition hover:bg-white hover:shadow-2xl hover:border-orange-100">
                    <div class="w-20 h-20 bg-emerald-100 rounded-3xl flex items-center justify-center text-emerald-600 mb-8 group-hover:scale-110 transition shadow-lg shadow-emerald-100">
                        <i data-lucide="smartphone" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-2xl font-black text-[#1E293B] mb-4 uppercase tracking-tight">Digital Ease</h3>
                    <p class="text-gray-500 leading-relaxed font-medium">Browse, customize, and order effortlessly. Our cross-platform experience makes dining a breeze.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- App CTA -->
    <section class="py-24 px-6 bg-slate-900 overflow-hidden relative">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-16 font-bold">
            <div class="flex-1 text-white relative z-10">
                <h2 class="text-5xl md:text-8xl font-black mb-8 leading-tight tracking-tighter uppercase">Flavor in Your <br><span class="text-orange-500 underline decoration-8">Pocket.</span></h2>
                <p class="text-slate-400 text-xl mb-12 font-medium">Take our full kitchen features with you. Download our mobile app for exclusive deals and faster checkout.</p>
                <div class="flex gap-4">
                    <div class="px-10 py-5 bg-white text-black rounded-2xl font-black flex items-center gap-3 cursor-pointer hover:bg-orange-500 hover:text-white transition shadow-xl">
                        <i data-lucide="smartphone" class="w-6 h-6"></i>
                        <span>APP STORE</span>
                    </div>
                    <div class="px-10 py-5 bg-white/10 text-white rounded-2xl font-black border border-white/10 cursor-pointer hover:bg-white/20 transition">
                        <span>PLAY STORE</span>
                    </div>
                </div>
            </div>
            <div class="flex-1 relative">
                <div class="w-[300px] h-[600px] mx-auto bg-slate-800 rounded-[3.5rem] border-[12px] border-slate-700 shadow-2xl relative overflow-hidden group">
                     <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop" class="w-full h-full object-cover" alt="App Preview">
                     <div class="absolute inset-0 bg-orange-500/20 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                </div>
                <!-- Decorative elements -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500 rounded-full blur-[100px] opacity-20"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500 rounded-full blur-[100px] opacity-20"></div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-50 py-24 px-6 text-center font-bold">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-center gap-3 mb-10">
                <div class="bg-orange-500 p-2.5 rounded-xl shadow-lg shadow-orange-500/30">
                    <i data-lucide="utensils-crossed" class="w-8 h-8 text-white"></i>
                </div>
                <h2 class="text-4xl font-black text-[#1E293B] tracking-tighter">FLAVORA <span class="text-orange-500 italic">KITCHEN</span></h2>
            </div>
            <p class="text-gray-400 text-xs tracking-[0.4em] uppercase mb-8">© 2026 Crafted by Antigravity Team &bull; Future of Dining</p>
            <div class="flex justify-center gap-12 font-black text-[#1E293B] text-sm tracking-widest uppercase">
                <a href="#" class="hover:text-orange-500 transition">Terms</a>
                <a href="#" class="hover:text-orange-500 transition">Privacy</a>
                <a href="#" class="hover:text-orange-500 transition">Contact</a>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
