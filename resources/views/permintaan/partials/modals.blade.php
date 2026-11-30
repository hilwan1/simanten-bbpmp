<div id="modal-verifikasi1" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-clipboard-check text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Ringkasan Permintaan</h3>
                </div>
                <button type="button" id="close-modal-verifikasi1" class="text-gray-400 hover:text-gray-600 transition" aria-label="Tutup">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="border-t border-b border-gray-200 py-4 my-4 max-h-96 overflow-y-auto">
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <div class="text-sm text-gray-600">Tanggal Permintaan</div>
                            <div class="font-medium" id="modal-tanggal"></div>
                        </div>
                        <div class="bg-blue-50 p-3 rounded-lg">
                            <div class="text-sm text-gray-600">Jumlah Barang</div>
                            <div class="font-medium" id="modal-jumlah-barang"></div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-3 rounded-lg">
                        <div class="text-sm font-medium text-gray-700 mb-2">Data Pemohon</div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            <div>
                                <div class="text-xs text-gray-500">Nama Pemohon</div>
                                <div class="font-medium" id="modal-nama-pemohon"></div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Unit Kerja</div>
                                <div class="font-medium" id="modal-unit-kerja"></div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 mb-2">Daftar Barang yang Diminta</div>
                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                            <table class="w-full">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">No</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">Kode Barang</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">Nama Barang</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">Jumlah</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600">Satuan</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-daftar-barang" class="divide-y divide-gray-200"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end items-center pt-4">
                <button type="button" id="lanjut-verifikasi2" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                    Lanjut ke Verifikasi Final <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal-verifikasi2" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-60">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Konfirmasi Final</h3>
                </div>
                <button type="button" id="close-modal-verifikasi2" class="text-gray-400 hover:text-gray-600 transition" aria-label="Tutup">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="border-t border-b border-gray-200 py-6 my-4">
                <div class="text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-question text-yellow-600 text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Konfirmasi Pengiriman</h4>
                    <p class="text-gray-600 mb-4">
                        Anda akan mengirim permintaan untuk
                        <span id="modal2-jumlah-barang" class="font-bold text-blue-600"></span>
                        atas nama
                        <span id="modal2-nama-pemohon" class="font-bold text-blue-600"></span>.
                    </p>
                    <p class="text-sm text-gray-500">
                        Pastikan data sudah benar. Permintaan tidak dapat dibatalkan setelah dikirim.
                    </p>
                </div>
            </div>

            <div class="flex justify-between items-center pt-4">
                <button type="button" id="kembali-verifikasi1" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </button>
                <button type="button" id="submit-final-permintaan" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-300">
                    <i class="fas fa-paper-plane mr-2"></i>Kirim Permintaan
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal-loading" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-70">
    <div class="relative top-20 mx-auto p-5 w-64">
        <div class="bg-white rounded-lg shadow-xl p-6">
            <div class="text-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                <p class="text-gray-700 font-medium">Mengirim permintaan...</p>
                <p class="text-sm text-gray-500 mt-1">Harap tunggu sebentar</p>
            </div>
        </div>
    </div>
</div>

<div id="modal-sukses" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-70">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Permintaan Berhasil!</h3>
                </div>
            </div>

            <div class="border-t border-b border-gray-200 py-6 my-4">
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-green-600 text-2xl"></i>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <div class="text-sm text-gray-500">Kode Permintaan</div>
                            <div id="modal-sukses-kode" class="text-2xl font-bold text-gray-900"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="text-left">
                                <div class="text-gray-500">Tanggal</div>
                                <div id="modal-sukses-tanggal" class="font-medium"></div>
                            </div>
                            <div class="text-right">
                                <div class="text-gray-500">Pemohon</div>
                                <div id="modal-sukses-pemohon" class="font-medium"></div>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-gray-200">
                            <div class="text-sm text-gray-500">Total Barang</div>
                            <div id="modal-sukses-jumlah" class="font-medium text-blue-600"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-center pt-4">
                <button type="button" id="btn-lihat-status" onclick="tutupModalSuksesDanRedirect()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<div id="alert-sukses-tengah"
     class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-80 p-6 text-center">
        <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
            <i class="fas fa-check text-green-600 text-3xl"></i>
        </div>

        <h3 class="text-lg font-bold text-gray-900 mb-1">Berhasil</h3>
        <p class="text-sm text-gray-600 mb-4">
            Permintaan Anda berhasil dikirim
        </p>

        <button type="button" id="btn-alert-sukses-oke"
                class="mt-2 w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
            Oke
        </button>
    </div>
</div>
