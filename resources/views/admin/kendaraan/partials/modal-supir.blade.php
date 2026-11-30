<div id="supirModal"
     class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 overflow-y-auto transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="relative inline-block w-full max-w-4xl p-0 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-xl shadow-xl">
            <div class="px-6 py-5 border-b border-gray-200 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-blue-100 mr-3">
                            <i class="fas fa-users text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Daftar Supir</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Kelola data supir</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeSupirModal()"
                            class="text-gray-400 hover:text-gray-500 transition-colors p-1 hover:bg-gray-100 rounded-lg"
                            aria-label="Tutup">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Tambah Supir Baru</h4>

                    <form id="supirForm" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" id="form_type" name="type" value="supir">
                        <input type="hidden" id="supir_id" name="id">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1" for="nama_supir_input">
                                Nama Supir <span class="text-red-500">*</span>
                            </label>
                            <div class="flex gap-2">
                                <input type="text"
                                       id="nama_supir_input"
                                       name="nama_supir"
                                       required
                                       placeholder="Masukkan nama lengkap supir"
                                       class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white transition-colors placeholder-gray-400">
                                <button type="submit"
                                        id="submitSupirBtn"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg flex items-center justify-center gap-2 font-medium transition-colors duration-200 min-w-[120px]">
                                    <i class="fas fa-save text-sm"></i>
                                    <span id="submitBtnText">Simpan</span>
                                </button>
                                <button type="button"
                                        onclick="resetSupirForm()"
                                        id="cancelEditBtn"
                                        class="hidden bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2.5 rounded-lg flex items-center justify-center gap-2 font-medium transition-colors duration-200">
                                    <i class="fas fa-times"></i>
                                    Batal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="mb-6">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               id="supirSearch"
                               placeholder="Cari supir berdasarkan nama..."
                               class="w-full pl-10 pr-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500"
                               oninput="searchSupir()">
                    </div>
                </div>

                <div id="supirLoading" class="text-center py-8">
                    <div class="flex justify-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                    <p class="text-gray-500 mt-2">Memuat data supir...</p>
                </div>

                <div id="supirContainer" class="hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Supir</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="supirTableBody" class="bg-white divide-y divide-gray-200"></tbody>
                        </table>
                    </div>

                    <div id="supirPagination" class="mt-4 flex justify-between items-center hidden">
                        <div class="text-sm text-gray-600">
                            Menampilkan <span id="supirStart">0</span>-<span id="supirEnd">0</span> dari <span id="supirTotal">0</span> supir
                        </div>
                        <div class="flex gap-1">
                            <button type="button" id="supirPrevBtn"
                                    onclick="loadSupirPage(-1)"
                                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                                    aria-label="Halaman sebelumnya">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </button>
                            <span id="supirPageInfo" class="px-3 py-1.5 text-sm">Halaman 1</span>
                            <button type="button" id="supirNextBtn"
                                    onclick="loadSupirPage(1)"
                                    class="px-3 py-1.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                                    aria-label="Halaman berikutnya">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div id="supirNoData" class="text-center py-8 hidden">
                        <i class="fas fa-user text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg font-medium">Belum ada data supir</p>
                        <p class="text-gray-400 text-sm mt-1">Mulai dengan menambahkan supir baru</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
