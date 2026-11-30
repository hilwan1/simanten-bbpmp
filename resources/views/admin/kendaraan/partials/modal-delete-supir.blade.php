<div id="deleteSupirModal"
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative inline-block w-full max-w-md p-0 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            <div class="px-6 py-5 border-b border-gray-200 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-red-100 mr-3">
                            <i class="fas fa-user-times text-red-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Hapus Supir</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Tindakan ini tidak dapat dibatalkan</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeDeleteSupirModal()"
                            class="text-gray-400 hover:text-gray-500 transition-colors p-1 hover:bg-gray-100 rounded-lg"
                            aria-label="Tutup">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <div class="mb-6">
                    <p class="text-gray-700 mb-4">
                        Anda akan menghapus supir:
                        <span id="delete_supir_nama" class="font-semibold text-red-600"></span>
                        <br>
                        <span class="text-sm text-gray-600">(ID: <span id="delete_supir_id" class="font-mono"></span>)</span>
                    </p>
                    <p class="text-gray-600 text-sm mb-2">
                        Untuk menghapus supir ini, ketik "<span class="font-mono font-bold">hapus</span>" pada kolom di bawah:
                    </p>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-medium text-gray-700" for="confirm_supir_text">
                        Ketik: <span class="font-mono font-bold">hapus</span>
                    </label>
                    <input type="text"
                           id="confirm_supir_text"
                           placeholder="Ketik 'hapus' untuk konfirmasi"
                           class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-white transition-colors placeholder-gray-400 tracking-wider font-mono text-center"
                           oninput="checkSupirConfirmation()"
                           autocomplete="off">

                    <div id="confirm_supir_error" class="text-sm text-red-600 hidden">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <span>Konfirmasi dengan mengetik teks yang diminta</span>
                    </div>

                    <div id="confirm_supir_success" class="text-sm text-green-600 hidden">
                        <i class="fas fa-check-circle mr-1"></i>
                        <span>Teks cocok! Anda dapat melanjutkan penghapusan.</span>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                    <button type="button"
                            onclick="closeDeleteSupirModal()"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg border border-gray-300 transition-colors duration-200">
                        Batalkan
                    </button>
                    <button type="button"
                            id="delete_supir_confirm_btn"
                            onclick="processDeleteSupir()"
                            disabled
                            class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg border border-red-600 transition-colors duration-200 flex items-center gap-2 opacity-50 cursor-not-allowed">
                        <i class="fas fa-trash text-sm"></i>
                        Hapus Supir
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
