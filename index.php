<?php
// Panggil konfigurasi API & template
require 'config/api.php';
require 'templates/header.php';

// Ambil data produk dari API
$response = getApiData('/products');

// Cek apakah API berhasil diakses
if ($response === null) {
    echo "<div class='bg-red-100 text-red-700 p-4 rounded'>
            Gagal mengambil data dari server API.
          </div>";
    require 'templates/footer.php';
    exit;
}

// Ambil array produk
$products = $response['products'];

// Ambil keyword pencarian dari form
$keyword = $_GET['search'] ?? '';

// Jika ada keyword pencarian (FILTER ARRAY PHP)
if (!empty($keyword)) {
    $products = array_filter($products, function ($product) use ($keyword) {
        return stripos($product['title'], $keyword) !== false;
    });
}

// Batasi data (misal 8 produk saja)
$products = array_slice($products, 0, 8);
?>


<form method="GET" class="mb-10">
    <div class="relative max-w-2xl mx-auto md:mx-0 flex items-center group">
        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <input
            type="text"
            name="search"
            placeholder="Cari produk impian Anda..."
            value="<?= htmlspecialchars($keyword); ?>"
            class="block w-full pl-11 pr-32 py-4 bg-white border border-gray-200 rounded-2xl leading-5 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 text-sm">

        <div class="absolute inset-y-2 right-2 flex">
            <button
                type="submit"
                class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all active:scale-95 shadow-md">
                Cari
            </button>
        </div>
    </div>

    <?php if ($keyword): ?>
        <p class="mt-3 text-sm text-gray-500">
            Menampilkan hasil untuk: <span class="font-semibold text-indigo-600">"<?= htmlspecialchars($keyword); ?>"</span>
        </p>
    <?php endif; ?>
</form>



<div class="flex items-center justify-between mb-8">
    <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">
        Daftar <span class="text-indigo-600">Produk</span>
    </h2>
    <span class="text-sm text-gray-500 font-medium bg-gray-100 px-3 py-1 rounded-full">
        Total: <?= count($products); ?> Items
    </span>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
    <?php if (empty($products)): ?>
        <div class="col-span-full bg-white border-2 border-dashed border-gray-200 p-12 rounded-2xl text-center">
            <div class="text-4xl mb-3">📦</div>
            <h3 class="text-lg font-bold text-gray-700">Data tidak ditemukan</h3>
            <p class="text-gray-500">Sepertinya belum ada produk yang tersedia saat ini.</p>
        </div>
    <?php else: ?>

        <?php foreach ($products as $product): ?>
            <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col">
                <div class="relative overflow-hidden aspect-video">
                    <img
                        src="<?= $product['thumbnail']; ?>"
                        alt="<?= $product['title']; ?>"
                        class="h-full w-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-3 right-3">
                        <span class="bg-white/90 backdrop-blur px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest text-indigo-600 shadow-sm">
                            <?= $product['category']; ?>
                        </span>
                    </div>
                </div>

                <div class="p-5 flex flex-col flex-grow">
                    <h3 class="font-bold text-gray-800 text-lg leading-tight mb-1 group-hover:text-indigo-600 transition-colors line-clamp-1">
                        <?= $product['title']; ?>
                    </h3>

                    <div class="flex items-baseline space-x-1 mb-4">
                        <span class="text-2xl font-black text-indigo-600">$<?= $product['price']; ?></span>
                        <span class="text-xs text-gray-400 font-medium">USD</span>
                    </div>

                    <div class="mt-auto">
                        <a
                            href="detail.php?id=<?= $product['id']; ?>"
                            class="block w-full text-center text-sm font-bold text-white bg-indigo-600 py-3 rounded-xl shadow-md hover:bg-indigo-700 hover:shadow-indigo-200 transition-all active:scale-95">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require 'templates/footer.php'; ?>