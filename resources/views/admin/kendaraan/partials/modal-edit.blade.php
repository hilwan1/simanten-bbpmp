<div id="editModal"
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative inline-block w-full max-w-md p-0 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            <div class="px-6 py-5 border-b border-gray-200 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-blue-100 mr-3">
                            <i class="fas fa-edit text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Edit Kendaraan</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Ubah informasi kendaraan</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeEditModal()"
                            class="text-gray-400 hover:text-gray-500 transition-colors p-1 hover:bg-gray-100 rounded-lg"
                            aria-label="Tutup">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <form id="editForm" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id" name="id">

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="edit_nama_kendaraan">
                            Nama Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="edit_nama_kendaraan"
                               name="nama_kendaraan"
                               required
                               placeholder="Contoh: Toyota Avanza"
                               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white transition-colors placeholder-gray-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="edit_plat_nomor">
                            Plat Nomor <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="edit_plat_nomor"
                               name="plat_nomor"
                               required
                               placeholder="Contoh: B 1234 ABC"
                               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white transition-colors placeholder-gray-400">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="edit_id_jenis">
                            Jenis Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="edit_id_jenis"
                                    name="id_jenis"
                                    required
                                    class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white appearance-none transition-colors pr-10">
                                <option value="">Pilih Jenis Kendaraan</option>
                                @foreach ($jenisKendaraan as $jenis)
                                    <option value="{{ $jenis->id_jenis }}">
                                        {{ strtoupper($jenis->nama_jenis) }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="edit_status">
                            Status Kendaraan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="edit_status"
                                    name="status"
                                    required
                                    class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white appearance-none transition-colors pr-10">
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                    <button type="button"
                            onclick="closeEditModal()"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg border border-gray-300 transition-colors duration-200">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg border border-blue-600 transition-colors duration-200 flex items-center gap-2">
                        <i class="fas fa-save text-sm"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
