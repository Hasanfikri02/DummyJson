<?php
// ==============================
// Proses Tambah Produk
// ==============================

require 'config/api.php';
require 'templates/header.php';

// Pastikan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<div class='bg-red-100 text-red-700 p-4 rounded'>
            Akses tidak valid.
          </div>";
    require 'templates/footer.php';
    exit;
}

// Ambil data dari form
$data = [
    'title'       => $_POST['title'],
    'price'       => $_POST['price'],
    'category'    => $_POST['category'],
    'description' => $_POST['description']
];

// Kirim data ke API
$result = postApiData('/products/add', $data);

// Jika API gagal
if ($result === null) {
    echo "<div class='bg-red-100 text-red-700 p-4 rounded'>
            Gagal mengirim data ke server API.
          </div>";
    require 'templates/footer.php';
    exit;
}
?>

<div class="max-w-3xl mx-auto py-12 px-4">
    <div class="bg-white rounded-[2rem] shadow-2xl shadow-indigo-100 overflow-hidden border border-gray-50 text-center">

        <div class="p-10 bg-gradient-to-b from-green-50 to-transparent">
            <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-green-200">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Produk Berhasil Ditambahkan</h2>
            <div class="inline-flex items-center px-4 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse mr-2"></span>
                Data berhasil dikirim ke server API
            </div>
        </div>

        <div class="px-8 pb-10">
            <div class="text-left">
                <div class="flex items-center justify-between mb-3 px-2">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Respon Server</h4>
                    <span class="text-[10px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded uppercase font-mono italic">JSON Format</span>
                </div>

                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-2xl blur opacity-10 group-hover:opacity-20 transition duration-1000"></div>
                    <pre class="relative bg-slate-900 text-indigo-300 p-6 rounded-2xl text-xs font-mono overflow-auto max-h-64 shadow-inner custom-scrollbar">
<?php print_r($result); ?>
                    </pre>
                </div>
            </div>

            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="index.php" class="w-full sm:w-auto bg-indigo-600 text-white px-10 py-4 rounded-2xl font-bold shadow-xl shadow-indigo-200 hover:bg-indigo-700 active:scale-95 transition-all flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 text-sm text-gray-500">
                        </path>
                    </svg>
                    Kembali ke Home
                </a>
                <a href="tambah.php" class="w-full sm:w-auto bg-white text-gray-600 px-10 py-4 rounded-2xl font-bold border border-gray-200 hover:bg-gray-50 transition-all text-sm">
                    Tambah Lagi
                </a>
            </div>
        </div>
    </div>
</div>



<?php require 'templates/footer.php'; ?>