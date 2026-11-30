<div id="modalKategori"
     data-store-url="{{ route('admin.barang.ajaxStore') }}"
     class="fixed inset-0 bg-black bg-opacity-40 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-lg shadow-lg p-4 sm:p-6">
        <h2 class="text-lg font-bold mb-4">Tambah Kategori</h2>
        <div class="mb-3">
            <label class="block font-medium" for="namaKategori">Nama Kategori</label>
            <input id="namaKategori" type="text" class="w-full border rounded px-3 py-2 text-sm sm:text-base">
        </div>
        <p id="errorKategori" class="text-red-600 text-sm hidden"></p>
        <div class="flex justify-end space-x-2 mt-4">
            <button type="button" onclick="closeKategoriModal()" class="px-3 sm:px-4 py-2 border rounded text-sm">Batal</button>
            <button type="button" onclick="simpanKategori()" class="px-3 sm:px-4 py-2 bg-green-600 text-white rounded text-sm">Simpan</button>
        </div>
    </div>
</div>
