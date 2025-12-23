<?php
// ==============================
// Halaman Detail Produk
// ==============================

// Panggil konfigurasi API & template
require 'config/api.php';
require 'templates/header.php';

// Cek apakah parameter id ada
if (!isset($_GET['id'])) {
    echo "<div class='bg-red-100 text-red-700 p-4 rounded'>
            ID produk tidak ditemukan.
          </div>";
    require 'templates/footer.php';
    exit;
}

// Ambil id dari URL
$id = intval($_GET['id']);

// Ambil detail produk dari API
$product = getApiData('/products/' . $id);

// Jika API gagal atau produk tidak ditemukan
if ($product === null || isset($product['message'])) {
    echo "<div class='bg-red-100 text-red-700 p-4 rounded'>
            Data produk tidak ditemukan.
          </div>";
    require 'templates/footer.php';
    exit;
}
?>

<nav class="flex mb-6 text-sm font-medium text-gray-500">
    <a href="index.php" class="hover:text-indigo-600 transition-colors">Produk</a>
    <span class="mx-2">/</span>
    <span class="text-gray-800">Detail Produk</span>
</nav>

<div class="bg-white rounded-3xl shadow-xl shadow-gray-100 overflow-hidden border border-gray-100">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">

        <div class="bg-gray-50 p-8 flex items-center justify-center relative">
            <div class="absolute top-4 left-4">
                <span class="bg-indigo-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">
                    <?= $product['category']; ?>
                </span>
            </div>
            <img
                src="<?= $product['thumbnail']; ?>"
                alt="<?= $product['title']; ?>"
                class="w-full max-w-md h-auto object-contain mix-blend-multiply drop-shadow-2xl transform hover:scale-105 transition-transform duration-500">
        </div>

        <div class="p-8 lg:p-12">
            <h2 class="text-3xl font-extrabold text-gray-900 leading-tight mb-4">
                <?= $product['title']; ?>
            </h2>

            <div class="flex items-center space-x-4 mb-6">
                <div class="flex items-center bg-yellow-50 px-3 py-1 rounded-lg">
                    <span class="text-yellow-500 mr-1 text-sm">★</span>
                    <span class="text-yellow-700 font-bold text-sm"><?= $product['rating']; ?></span>
                </div>
                <div class="text-sm text-gray-500">
                    <span class="font-semibold text-green-600">● Tersedia:</span> <?= $product['stock']; ?> unit
                </div>
            </div>

            <div class="mb-8">
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Deskripsi</h4>
                <p class="text-gray-600 leading-relaxed italic">
                    "<?= $product['description']; ?>"
                </p>
            </div>

            <div class="bg-indigo-50 border border-indigo-100 p-6 rounded-xl mb-8 flex items-center justify-between">
                <div>
                    <span class="text-indigo-400 text-xs font-bold uppercase block mb-1">Harga Terbaik</span>
                    <span class="text-4xl font-black text-indigo-700">$<?= $product['price']; ?></span>
                </div>
            </div>

            <div class="flex justify-center sm:justify-start">
                <a
                    href="index.php"
                    class="
                        inline-flex items-center justify-center
                        w-full sm:w-auto
                        px-6 py-4
                        bg-indigo-600 text-white font-semibold
                        rounded-xl
                        shadow-lg shadow-indigo-200
                        hover:bg-indigo-700 hover:shadow-indigo-300
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                        active:scale-95
                        transition-all duration-200
                    ">
                    ← Kembali ke Katalog
                </a>
            </div>

        </div>

    </div>
</div>

<?php require 'templates/footer.php'; ?>