<div x-data="{ open: false }" @keydown.escape.window="open = false">
    <button @click="open = true"
        class="bg-blue-600 hover:bg-blue-700 text-white px-3 sm:px-4 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium flex items-center shadow-md hover:shadow-lg text-sm sm:text-base">
        <i class="fas fa-plus mr-1 sm:mr-2"></i>
        <span class="hidden sm:inline">Tambah Barang</span>
        <span class="inline sm:hidden">Tambah</span>
    </button>

    <div x-show="open"
        @click="open = false"
        class="fixed inset-0 bg-black bg-opacity-40 z-40 transition-opacity duration-300"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        style="display: none;">
    </div>

    <div x-show="open"
        class="fixed inset-0 z-50 overflow-y-auto"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        style="display: none;">

        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="open = false">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div class="inline-block w-full max-w-lg p-4 sm:p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl relative">
                <div class="flex items-center justify-between mb-4 pb-3 border-b">
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-900">
                        <i class="fas fa-plus-circle mr-2 text-blue-600"></i>
                        Tambah Barang Baru
                    </h3>
                    <button type="button" @click="open = false"
                            class="text-gray-400 hover:text-gray-500 transition-colors"
                            aria-label="Tutup">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <form action="{{ route('admin.barang.store') }}" method="POST">
                    @csrf

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Kode Barang <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                name="kode_barang"
                                required
                                placeholder="Masukkan kode barang"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Barang <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                name="nama_barang"
                                required
                                placeholder="Masukkan nama barang"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Satuan <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                name="satuan"
                                required
                                placeholder="Contoh: Unit, Pcs, Buah"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Stock Awal <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                name="stock"
                                min="0"
                                required
                                placeholder="0"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm sm:text-base">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Status Barang <span class="text-red-500">*</span>
                            </label>
                            <select name="stat_barang"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white text-sm sm:text-base">
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-sm font-medium text-gray-700">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <button type="button"
                                        onclick="openKategoriModal()"
                                        class="text-xs sm:text-sm text-green-600 hover:text-green-700 font-medium flex items-center gap-1 transition-colors">
                                    <i class="fas fa-plus-circle text-xs"></i>
                                    Tambah Kategori
                                </button>
                            </div>
                            <select id="selectKategori"
                                    name="id_kategori"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white text-sm sm:text-base">
                                <option value="">Pilih Kategori</option>
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                        <button type="button"
                                @click="open = false"
                                class="px-3 sm:px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-200">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-3 sm:px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors duration-200 flex items-center gap-2">
                            <i class="fas fa-save"></i>
                            Simpan Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
