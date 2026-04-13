<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - Flavora Kitchen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen flex items-center justify-center p-6 text-gray-900">
    <div class="max-w-md w-full">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-500 rounded-2xl shadow-xl shadow-orange-500/30 mb-6 font-black text-white text-3xl">
                F
            </div>
            <h1 class="text-3xl font-black text-slate-900 mb-2 tracking-tight">Staff Portal</h1>
            <p class="text-slate-500 font-medium tracking-tight leading-relaxed px-10">Enter your credentials to access the digital kitchen management.</p>
        </div>

        <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-gray-100">
            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1 uppercase tracking-widest text-[10px]">Email Address</label>
                    <div class="relative">
                        <input type="email" name="email" required class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition outline-none text-slate-900 font-medium pl-12" placeholder="admin@flavora.com">
                        <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-1 uppercase tracking-widest text-[10px]">Password</label>
                    <div class="relative">
                        <input type="password" name="password" required class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition outline-none text-slate-900 font-medium pl-12" placeholder="••••••••">
                        <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between ml-1">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" class="w-5 h-5 border-gray-300 rounded-lg text-orange-500 focus:ring-orange-500">
                        <span class="text-sm text-slate-600 font-medium group-hover:text-orange-600 transition">Remember me</span>
                    </label>
                    <a href="#" class="text-sm text-orange-600 font-bold hover:underline">Forgot?</a>
                </div>

                <button type="submit" class="w-full py-5 bg-orange-500 text-white rounded-2xl font-black text-lg transition shadow-2xl shadow-orange-500/30 hover:bg-orange-600 active:scale-[0.98] mt-4 flex items-center justify-center gap-2">
                    <span>SIGN IN</span>
                    <i data-lucide="log-in" class="w-6 h-6"></i>
                </button>
            </form>
        </div>

        <p class="text-center mt-10 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
            Flavora Kitchen Technology &copy; 2026
        </p>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
