<?php
require 'templates/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Tambah <span class="text-indigo-600">Produk Baru</span>
        </h2>
        <p class="text-gray-500 mt-2 text-sm">Lengkapi formulir di bawah ini untuk menambahkan inventaris produk ke sistem.</p>
    </div>

    <form action="proses_tambah.php" method="POST" class="bg-white p-8 rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-bold text-gray-700 tracking-wide">Nama Produk</label>
                <input
                    type="text"
                    name="title"
                    placeholder="Contoh: Blezzer"
                    required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-sm">
            </div>

            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700 tracking-wide">Harga (USD)</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-400 font-medium">$</span>
                    <input
                        type="number"
                        name="price"
                        placeholder="0.00"
                        required
                        class="w-full pl-8 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-sm">
                </div>
            </div>

            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700 tracking-wide">Kategori</label>
                <input
                    type="text"
                    name="category"
                    placeholder="Fashion, Beauty, dll"
                    required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-sm">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-bold text-gray-700 tracking-wide">Deskripsi Produk</label>
                <textarea
                    name="description"
                    rows="4"
                    placeholder="Jelaskan spesifikasi singkat produk..."
                    required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white transition-all outline-none text-sm resize-none"></textarea>
            </div>
        </div>

        <div class="mt-8 flex flex-col md:flex-row gap-4 items-center">
            <button
                type="submit"
                class="w-full md:w-auto px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-0.5 transition-all active:scale-95">
                Simpan Produk
            </button>
            <a href="index.php" class="text-sm font-semibold text-gray-400 hover:text-gray-600 transition-colors">
                Batal dan Kembali
            </a>
        </div>
    </form>
</div>

<?php require 'templates/footer.php'; ?>