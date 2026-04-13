<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Flavora Kitchen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-orange-600 text-white p-6 shadow-xl">
            <h1 class="text-2xl font-bold mb-8">Admin Menu</h1>
            <nav>
                <a href="/admin" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-orange-700 font-bold bg-orange-700 mb-2">Dashboard</a>
                <a href="/admin/categories" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-orange-700">Categories</a>
                <a href="/admin/products" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-orange-700">Products</a>
                <a href="/admin/orders" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-orange-700">Orders</a>
                <a href="/" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-orange-700 mt-10">Back to Website</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-10 overflow-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Dashboard Overview</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-orange-500">
                    <p class="text-gray-500 font-semibold uppercase tracking-wider text-sm">Total Categories</p>
                    <p class="text-4xl font-bold text-gray-800 mt-2">{{ $stats['categories'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
                    <p class="text-gray-500 font-semibold uppercase tracking-wider text-sm">Total Products</p>
                    <p class="text-4xl font-bold text-gray-800 mt-2">{{ $stats['products'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
                    <p class="text-gray-500 font-semibold uppercase tracking-wider text-sm">Total Orders</p>
                    <p class="text-4xl font-bold text-gray-800 mt-2">{{ $stats['orders'] }}</p>
                </div>
            </div>

            <div class="mt-12 bg-white p-8 rounded-xl shadow-md">
                <h3 class="text-xl font-bold mb-4">Welcome, Admin!</h3>
                <p class="text-gray-600">Use the sidebar to manage your digital menu. You can add categories, update product prices, and track incoming orders from the mobile app.</p>
            </div>
        </div>
    </div>
</body>
</html>
