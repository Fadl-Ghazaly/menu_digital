<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu - Flavora Kitchen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#FDFDFC] text-gray-900">
    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-lg border-b border-gray-100 px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between font-bold">
            <div class="flex items-center gap-2">
                <div class="bg-orange-500 p-1.5 rounded-lg shadow-lg shadow-orange-500/30">
                    <i data-lucide="utensils-crossed" class="w-5 h-5 text-white"></i>
                </div>
                <h1 class="text-2xl font-black tracking-tight text-gray-900">Flavora <span class="text-orange-500">Kitchen</span></h1>
            </div>
            <div class="flex items-center gap-6">
                <a href="/" class="text-gray-600 font-medium hover:text-orange-600 transition">Home</a>
                @auth
                <a href="/admin" class="bg-orange-500 text-white px-5 py-2 rounded-xl font-bold hover:bg-orange-600 transition">Dashboard</a>
                @else
                <a href="/login" class="text-orange-600 font-bold hover:underline">Staff Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="py-16 px-6 text-center max-w-4xl mx-auto">
        <span class="inline-block px-4 py-1.5 bg-orange-100 text-orange-600 rounded-full text-xs font-bold uppercase tracking-widest mb-4">Discover Menu</span>
        <h2 class="text-5xl font-extrabold text-[#1E293B] mb-6 leading-tight font-black">A Culinary Journey in <br>Every Single Bite</h2>
        <p class="text-gray-500 text-lg leading-relaxed font-medium">Browse our carefully curated selection of global cuisines, made with the freshest ingredients and culinary passion.</p>
    </header>

    <!-- Categories -->
    <section class="max-w-7xl mx-auto px-6 mb-16 overflow-x-auto whitespace-nowrap scrollbar-hide flex gap-4 pb-4">
        <button class="px-8 py-3 bg-orange-500 text-white rounded-2xl font-black shadow-xl shadow-orange-500/20 transition">All Items</button>
        @foreach($categories as $category)
        <button class="px-8 py-3 bg-white text-gray-500 border border-gray-100 rounded-2xl font-bold hover:border-orange-500 hover:text-orange-500 transition shadow-sm">{{ $category->name }}</button>
        @endforeach
    </section>

    <!-- Products Grid -->
    <main class="max-w-7xl mx-auto px-6 pb-24 text-gray-900">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($products as $product)
            <div class="group bg-white border border-gray-100 rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black text-orange-600 border border-orange-100 uppercase tracking-widest">{{ $product->category->name }}</span>
                    </div>
                </div>
                <div class="p-8">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-black text-gray-900 leading-tight">{{ $product->name }}</h3>
                        <span class="text-2xl font-black text-orange-500">${{ number_format($product->price, 2) }}</span>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed mb-8 line-clamp-2 font-medium">{{ $product->description }}</p>
                    <button class="w-full py-4 bg-[#1E293B] text-white rounded-2xl font-black flex items-center justify-center gap-2 group-hover:bg-orange-500 transition duration-300">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                        <span>Order Now</span>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </main>

    <footer class="bg-[#1E293B] py-20 px-6 text-center text-white font-bold">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl font-black mb-4">Flavora Kitchen</h2>
            <p class="text-slate-400 max-w-lg mx-auto mb-8 text-sm font-medium">Experience the art of digital dining. Fresh ingredients, masterful chefs, and an effortless ordering experience.</p>
            <div class="flex justify-center gap-6 mb-12">
                <a href="#" class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center hover:bg-orange-500 transition shadow-lg"><i data-lucide="instagram" class="w-6 h-6"></i></a>
                <a href="#" class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center hover:bg-orange-500 transition shadow-lg"><i data-lucide="facebook" class="w-6 h-6"></i></a>
                <a href="#" class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center hover:bg-orange-500 transition shadow-lg"><i data-lucide="twitter" class="w-6 h-6"></i></a>
            </div>
            <p class="text-[10px] text-slate-500 tracking-[0.3em] uppercase">© 2026 Flavora Digital Kitchen &bull; All Rights Reserved</p>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
