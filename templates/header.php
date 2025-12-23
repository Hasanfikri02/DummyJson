<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>API - Produk</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
    <nav class="bg-gradient-to-r from-blue-700 via-indigo-600 to-blue-700 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2 group cursor-pointer">
                <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center shadow-sm group-hover:rotate-12 transition-transform duration-300">
                    <span class="text-indigo-600 font-black text-xs">DJ</span>
                </div>
                <h1 class="text-white text-xl font-extrabold tracking-tight">
                    DummyJSON <span class="font-light opacity-80">- Produk</span>
                </h1>
            </div>

            <div class="flex items-center space-x-6">
                <a href="index.php" class="text-white text-sm font-medium opacity-90 hover:opacity-100 transition-opacity relative group">
                    Home
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-white transition-all duration-300 group-hover:w-full"></span>
                </a>
                
                <a href="tambah.php" class="bg-white/10 text-white border border-white/30 px-5 py-2 rounded-full text-sm font-semibold backdrop-blur-sm hover:bg-white hover:text-indigo-600 transition-all duration-300 shadow-sm active:scale-95">
                    + Tambah Produk
                </a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6 mt-4">