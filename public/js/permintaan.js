document.addEventListener('DOMContentLoaded', function() {
    // Set tanggal hari ini
    document.getElementById('tanggal-permintaan').valueAsDate = new Date();

    let barangDipilih = null;
    let keranjangBarang = [];
    let debounceTimer;
    
    // Load state dari sessionStorage atau localStorage
    let kategoriSaatIni = sessionStorage.getItem('kategori_terpilih') || '';
    let searchKeyword = sessionStorage.getItem('search_keyword') || '';
    
    // VARIABEL UNTUK DATA PEGAWAI
    let selectedPegawaiId = null;
    let selectedTimKerjaId = null;
    
    // ===============================
    // FUNGSI INISIALISASI DATA
    // ===============================
    
    // Load data dari session jika ada
    function loadSessionData() {
        selectedTimKerjaId = sessionStorage.getItem('selected_timkerja') || null;
        selectedPegawaiId = sessionStorage.getItem('selected_pegawai') || null;
        
        if (selectedTimKerjaId) {
            document.getElementById('unit-kerja').value = selectedTimKerjaId;
            loadPegawaiByTimKerja(selectedTimKerjaId);
        }
        
        if (selectedPegawaiId) {
            setTimeout(() => {
                const pegawaiSelect = document.getElementById('nama-pegawai');
                if (pegawaiSelect) {
                    pegawaiSelect.value = selectedPegawaiId;
                    updatePegawaiData(selectedPegawaiId);
                }
            }, 500);
        }
    }
    
    // Panggil fungsi load data saat halaman dimuat
    loadSessionData();
    
    // Jika ada kategori yang tersimpan, set ulang dropdown dan tampilkan barang
    if (kategoriSaatIni) {
        document.getElementById('kategori-barang').value = kategoriSaatIni;
        const searchInput = document.getElementById('search-barang');
        searchInput.disabled = false;
        
        // Jika ada search keyword, set juga
        if (searchKeyword) {
            searchInput.value = searchKeyword;
        }
        
        // Load barang berdasarkan kategori yang disimpan
        setTimeout(() => {
            if (searchKeyword) {
                searchBarang(kategoriSaatIni, searchKeyword);
            } else {
                loadBarangByKategori(kategoriSaatIni);
            }
        }, 100);
    }

    // ===============================
    // EVENT LISTENER UNTUK UNIT KERJA DAN PEGAWAI
    // ===============================
    
    // Event listener untuk unit kerja
    document.getElementById('unit-kerja').addEventListener('change', function() {
        const timKerjaId = this.value;
        const pegawaiSelect = document.getElementById('nama-pegawai');
        
        if (timKerjaId) {
            selectedTimKerjaId = timKerjaId;
            sessionStorage.setItem('selected_timkerja', timKerjaId);
            
            // Load data pegawai berdasarkan tim kerja
            loadPegawaiByTimKerja(timKerjaId);
            
            // Reset data pegawai
            resetPegawaiData();
        } else {
            selectedTimKerjaId = null;
            sessionStorage.removeItem('selected_timkerja');
            
            pegawaiSelect.innerHTML = '<option value="">Pilih Pegawai</option>';
            pegawaiSelect.disabled = true;
            resetPegawaiData();
        }
    });

    // Event listener untuk nama pegawai
    document.getElementById('nama-pegawai').addEventListener('change', function() {
        const pegawaiId = this.value;
        const selectedOption = this.options[this.selectedIndex];
        
        if (pegawaiId) {
            selectedPegawaiId = pegawaiId;
            sessionStorage.setItem('selected_pegawai', pegawaiId);
            
            // Isi data pegawai
            updatePegawaiData(pegawaiId);
            
            // Simpan ke session server
            saveSessionToServer(selectedTimKerjaId, pegawaiId);
        } else {
            selectedPegawaiId = null;
            sessionStorage.removeItem('selected_pegawai');
            resetPegawaiData();
        }
    });

    // ===============================
    // FUNGSI UNTUK MANAJEMEN DATA PEGAWAI
    // ===============================
    
    // Fungsi untuk load pegawai berdasarkan tim kerja (hanya PJ Permintaan Barang)
    function loadPegawaiByTimKerja(timKerjaId) {
        const pegawaiSelect = document.getElementById('nama-pegawai');
        pegawaiSelect.innerHTML = '<option value="">Memuat data...</option>';
        pegawaiSelect.disabled = true;
        
        fetch(`/permintaan/api/pegawai-by-timkerja/${timKerjaId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.count === 0 || data.data.length === 0) {
                        // Tidak ada PJ Permintaan Barang di unit kerja ini
                        pegawaiSelect.innerHTML = '<option value="">-- Tidak ada PJ Permintaan Barang --</option>';
                        pegawaiSelect.disabled = true;
                    } else {
                        pegawaiSelect.innerHTML = '<option value="">Pilih Nama Pegawai (PJ)</option>';
                        data.data.forEach(pegawai => {
                            const option = document.createElement('option');
                            option.value = pegawai.id_pegawai;
                            option.textContent = `${pegawai.nama_lengkap} - ${pegawai.nip}`;
                            option.setAttribute('data-nama', pegawai.nama_lengkap);
                            option.setAttribute('data-nip', pegawai.nip);
                            option.setAttribute('data-email', pegawai.email);
                            option.setAttribute('data-no_hp', pegawai.no_hp);
                            pegawaiSelect.appendChild(option);
                        });
                        pegawaiSelect.disabled = false;
                        
                        // Jika ada selectedPegawaiId, set value
                        if (selectedPegawaiId) {
                            pegawaiSelect.value = selectedPegawaiId;
                            updatePegawaiData(selectedPegawaiId);
                        }
                    }
                } else {
                    pegawaiSelect.innerHTML = '<option value="">Gagal load data</option>';
                    pegawaiSelect.disabled = true;
                }
            })
            .catch(error => {
                console.error('Error loading pegawai:', error);
                pegawaiSelect.innerHTML = '<option value="">Error loading data</option>';
                pegawaiSelect.disabled = true;
            });
    }
    
    // Fungsi untuk update data pegawai di form
    function updatePegawaiData(pegawaiId) {
        const pegawaiSelect = document.getElementById('nama-pegawai');
        const selectedOption = pegawaiSelect.options[pegawaiSelect.selectedIndex];
        
        if (selectedOption && selectedOption.value === pegawaiId) {
            document.getElementById('nip-pemohon').value = selectedOption.getAttribute('data-nip') || '';
            document.getElementById('email-pemohon').value = selectedOption.getAttribute('data-email') || '';
            document.getElementById('nohp-pemohon').value = selectedOption.getAttribute('data-no_hp') || '';
            document.getElementById('id_pegawai').value = pegawaiId;
        }
    }
    
    // Fungsi untuk reset data pegawai
    function resetPegawaiData() {
        document.getElementById('nip-pemohon').value = '';
        document.getElementById('email-pemohon').value = '';
        document.getElementById('nohp-pemohon').value = '';
        document.getElementById('id_pegawai').value = '';
        selectedPegawaiId = null;
    }
    
    // Fungsi untuk menyimpan session ke server
    function saveSessionToServer(timKerjaId, pegawaiId) {
        fetch('/permintaan/set-session', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                id_timker: timKerjaId,
                id_pegawai: pegawaiId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                console.error('Gagal menyimpan session:', data.message);
            }
        })
        .catch(error => {
            console.error('Error saving session:', error);
        });
    }

    // ===============================
    // EVENT LISTENER UNTUK BARANG (SAMA DENGAN SEBELUMNYA)
    // ===============================
    
    // Event listener untuk kategori barang
    document.getElementById('kategori-barang').addEventListener('change', function() {
        const searchInput = document.getElementById('search-barang');
        if (this.value) {
            searchInput.disabled = false;
            searchInput.focus();
            kategoriSaatIni = this.value;
            // Simpan ke sessionStorage
            sessionStorage.setItem('kategori_terpilih', this.value);
            // Reset search keyword
            searchKeyword = '';
            sessionStorage.setItem('search_keyword', '');
            searchInput.value = '';
            
            // Load barang berdasarkan kategori yang dipilih
            loadBarangByKategori(this.value);
        } else {
            searchInput.disabled = true;
            searchInput.value = '';
            hideDaftarBarang();
            kategoriSaatIni = '';
            searchKeyword = '';
            // Hapus dari sessionStorage
            sessionStorage.removeItem('kategori_terpilih');
            sessionStorage.removeItem('search_keyword');
        }
    });

    // Event listener untuk pencarian barang dengan debounce
    document.getElementById('search-barang').addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const kategori = document.getElementById('kategori-barang').value;
        const keyword = this.value.trim();
        searchKeyword = keyword;
        // Simpan search keyword ke sessionStorage
        sessionStorage.setItem('search_keyword', keyword);
        
        if (kategori && keyword.length >= 2) {
            debounceTimer = setTimeout(() => {
                searchBarang(kategori, keyword);
            }, 500);
        } else if (kategori && keyword.length === 0) {
            // Jika search dikosongkan, tampilkan semua barang dari kategori
            searchKeyword = '';
            sessionStorage.setItem('search_keyword', '');
            loadBarangByKategori(kategori);
        } else {
            hideDaftarBarang();
        }
    });

    // ===============================
    // EVENT LISTENER UNTUK MODAL
    // ===============================
    
    // Event listener untuk tombol modal verifikasi 1
    document.getElementById('close-modal-verifikasi1').addEventListener('click', tutupModalVerifikasi1);
    document.getElementById('lanjut-verifikasi2').addEventListener('click', lanjutKeVerifikasi2);
    
    // Event listener untuk tombol modal verifikasi 2
    document.getElementById('close-modal-verifikasi2').addEventListener('click', tutupModalVerifikasi2);
    document.getElementById('kembali-verifikasi1').addEventListener('click', kembaliKeVerifikasi1);
    document.getElementById('submit-final-permintaan').addEventListener('click', submitPermintaanFinal);

    // ===============================
    // FUNGSI UNTUK MANAJEMEN BARANG
    // ===============================
    
    // FUNGSI UNTUK MANAJEMEN BARANG - PERBAIKAN URL
// Fungsi untuk load barang berdasarkan kategori
function loadBarangByKategori(kategoriId) {
    const searchLoading = document.getElementById('search-loading');
    searchLoading.classList.remove('hidden');
    
    // PERBAIKAN: Ubah URL dari /api/... menjadi /permintaan/api/...
    fetch(`/permintaan/api/barang-by-kategori/${kategoriId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                tampilkanHasilPencarian(data.data);
            } else {
                console.error('Error loading barang');
            }
        })
        .catch(error => {
            console.error('Error:', error);
        })
        .finally(() => {
            searchLoading.classList.add('hidden');
        });
}

    // Fungsi pencarian barang dari database
    function searchBarang(kategoriId, keyword) {
    const searchLoading = document.getElementById('search-loading');
    searchLoading.classList.remove('hidden');
    
    // PERBAIKAN: Ubah URL dari /api/search-barang menjadi /permintaan/api/search-barang
    fetch('/permintaan/api/search-barang', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            kategori: kategoriId,
            search: keyword
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            tampilkanHasilPencarian(data.data);
        } else {
            console.error('Error searching barang');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    })
    .finally(() => {
        searchLoading.classList.add('hidden');
    });
}

    // Tampilkan hasil pencarian dengan indikator stok
    function tampilkanHasilPencarian(hasil) {
        const listBarang = document.getElementById('list-barang');
        const daftarBarang = document.getElementById('daftar-barang');
        
        if (hasil.length > 0) {
            listBarang.innerHTML = hasil.map(barang => {
                const stok = parseInt(barang.stock || 0);
                const tersedia = stok > 0;
                const kelasBorder = tersedia ? 'border-gray-200 hover:border-blue-500' : 'border-red-300';
                const kelasBg = tersedia ? 'bg-white' : 'bg-red-50';
                const indikatorStok = tersedia ? 
                    `<span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded">Tersedia</span>` : 
                    `<span class="text-xs text-red-600 bg-red-100 px-2 py-1 rounded">Tidak Tersedia</span>`;
                
                return `
                    <div class="${kelasBg} p-3 rounded-lg border ${kelasBorder} cursor-pointer transition duration-200 barang-item" 
                         data-id="${barang.id || barang.id_barang}"
                         data-kode="${barang.kode_barang}"
                         data-nama="${barang.nama_barang}"
                         data-satuan="${barang.satuan}"
                         data-stock="${stok}"
                         data-tersedia="${tersedia}">
                        <div class="flex justify-between items-center">
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">${barang.nama_barang}</div>
                                <div class="text-sm text-gray-600">Kode: ${barang.kode_barang}</div>
                            </div>
                            <div class="text-right ml-4">
                                <div class="text-sm text-gray-500 mb-1">${barang.satuan || '-'}</div>
                                ${indikatorStok}
                            </div>
                        </div>
                        ${!tersedia ? 
                            '<div class="mt-2 text-xs text-red-500 italic">Barang tidak dapat ditambahkan ke permintaan</div>' : 
                            ''
                        }
                    </div>
                `;
            }).join('');
            
            daftarBarang.classList.remove('hidden');
            
            // Event listener untuk memilih barang
            document.querySelectorAll('.barang-item').forEach(item => {
                item.addEventListener('click', function() {
                    const tersedia = this.dataset.tersedia === 'true';
                    if (!tersedia) {
                        tampilkanToastError('Barang tidak tersedia, tidak dapat dipilih');
                        return;
                    }
                    
                    pilihBarang({
                        id: this.dataset.id,
                        kode: this.dataset.kode,
                        nama: this.dataset.nama,
                        satuan: this.dataset.satuan,
                        stock: parseInt(this.dataset.stock)
                    });
                });
            });
        } else {
            listBarang.innerHTML = '<div class="text-center text-gray-500 py-4">Tidak ada barang ditemukan</div>';
            daftarBarang.classList.remove('hidden');
        }
    }

    // Sembunyikan daftar barang
    function hideDaftarBarang() {
        document.getElementById('daftar-barang').classList.add('hidden');
    }

    // Tampilkan kembali daftar barang yang sebelumnya
    function showDaftarBarang() {
        if (kategoriSaatIni) {
            if (searchKeyword) {
                searchBarang(kategoriSaatIni, searchKeyword);
            } else {
                loadBarangByKategori(kategoriSaatIni);
            }
        }
    }

    // Fungsi pilih barang dengan validasi stok
    function pilihBarang(barang) {
        // Validasi stok
        if (barang.stock <= 0) {
            tampilkanToastError('Barang tidak tersedia, tidak dapat dipilih');
            return;
        }
        
        barangDipilih = barang;
        document.getElementById('nama-barang-dipilih').textContent = barang.nama;
        document.getElementById('kode-barang-dipilih').textContent = `(${barang.kode})`;
        document.getElementById('satuan-barang').value = barang.satuan;
        document.getElementById('jumlah-barang').value = '';
        
        // Tambah informasi stok minimum
        document.getElementById('jumlah-barang').max = barang.stock;
        document.getElementById('jumlah-barang').placeholder = `Min: 1`;
        
        document.getElementById('form-jumlah').classList.remove('hidden');
    }

    // Event listener untuk batal pilih
    document.getElementById('batal-pilih').addEventListener('click', function() {
        barangDipilih = null;
        document.getElementById('form-jumlah').classList.add('hidden');
        // Tampilkan kembali daftar barang setelah batal
        setTimeout(() => {
            showDaftarBarang();
        }, 100);
    });

    // Event listener untuk tambah ke keranjang dengan validasi stok
    document.getElementById('tambah-ke-keranjang').addEventListener('click', function() {
        // Validasi apakah pegawai sudah dipilih
        if (!selectedPegawaiId) {
            tampilkanToastError('Silakan pilih pegawai terlebih dahulu');
            return;
        }
        
        const jumlah = parseInt(document.getElementById('jumlah-barang').value);
        const stockTersedia = barangDipilih.stock;
        
        if (!jumlah || jumlah < 1) {
            tampilkanToastError('Masukkan jumlah yang valid');
            return;
        }
        
        // Validasi stok
        if (jumlah > stockTersedia) {
            tampilkanToastError(`Jumlah melebihi stok tersedia.`);
            return;
        }
        
        // Cek apakah barang sudah ada di keranjang
        const barangSudahAda = keranjangBarang.find(item => item.kode === barangDipilih.kode);
        if (barangSudahAda) {
            const totalSetelahDitambah = barangSudahAda.jumlah + jumlah;
            if (totalSetelahDitambah > stockTersedia) {
                tampilkanToastError(`Total jumlah barang "${barangDipilih.nama}" melebihi stok tersedia`);
                return;
            }
            // Update jumlah jika barang sudah ada
            barangSudahAda.jumlah = totalSetelahDitambah;
            tampilkanToastSukses(`Jumlah barang "${barangDipilih.nama}" diperbarui menjadi ${totalSetelahDitambah}`);
        } else {
            // Tambah ke keranjang
            keranjangBarang.push({
                ...barangDipilih,
                jumlah: jumlah,
            });
            tampilkanToastSukses('Barang berhasil ditambahkan ke daftar permintaan');
        }
        
        // Update tabel
        updateTabelPermintaan();
        
        // Reset form
        barangDipilih = null;
        document.getElementById('form-jumlah').classList.add('hidden');
        document.getElementById('search-barang').value = '';
        document.getElementById('kategori-barang').value = '';
        document.getElementById('search-barang').disabled = true;
        
        // Clear session storage
        kategoriSaatIni = '';
        searchKeyword = '';
        sessionStorage.removeItem('kategori_terpilih');
        sessionStorage.removeItem('search_keyword');
        
        hideDaftarBarang();
        
        // Enable submit button jika semua valid
        validateSubmitButton();
    });

    // ===============================
    // ALERT SUKSES TENGAH (CLEAN VERSION)
    // ===============================
    const alertSukses = document.getElementById('alert-sukses-tengah');
    const btnAlertOke = document.getElementById('btn-alert-sukses-oke');

    function tampilkanAlertSuksesTengah() {
        alertSukses.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function tutupAlertSuksesTengah() {
        alertSukses.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Klik tombol OKE
    btnAlertOke.addEventListener('click', tutupAlertSuksesTengah);

    // Klik area gelap (overlay)
    alertSukses.addEventListener('click', function (e) {
        if (e.target === alertSukses) {
            tutupAlertSuksesTengah();
        }
    });

    // ===============================
    // MODAL VERIFIKASI 2 LANGKAH - REVISI
    // ===============================

    // Variabel global untuk menyimpan data sementara
    let dataPermintaanSementara = null;
    let submitButtonElement = null;

    // Event listener untuk submit permintaan dengan validasi stok
    document.getElementById('submit-permintaan').addEventListener('click', function() {
        // Validasi apakah pegawai sudah dipilih
        if (!selectedPegawaiId) {
            tampilkanToastError('Harap pilih pegawai terlebih dahulu');
            return;
        }
        
        const tanggalPermintaan = document.getElementById('tanggal-permintaan').value;
        const namaPegawai = document.getElementById('nama-pegawai').options[document.getElementById('nama-pegawai').selectedIndex]?.text || '';
        const nipPegawai = document.getElementById('nip-pemohon').value;
        const unitKerja = document.getElementById('unit-kerja').options[document.getElementById('unit-kerja').selectedIndex]?.text || '';
        
        if (!tanggalPermintaan) {
            tampilkanToastError('Harap pilih tanggal permintaan terlebih dahulu');
            return;
        }
        
        if (keranjangBarang.length === 0) {
            tampilkanToastError('Harap tambahkan barang terlebih dahulu');
            return;
        }
        
        // Validasi stok sebelum menampilkan modal
        const adaBarangMelebihiStok = keranjangBarang.some(barang => barang.jumlah > barang.stock);
        if (adaBarangMelebihiStok) {
            tampilkanToastError('Ada barang yang melebihi stok tersedia. Periksa kembali daftar permintaan.');
            return;
        }
        
        // Simpan referensi ke tombol submit
        submitButtonElement = this;
        
        // Simpan data sementara
        dataPermintaanSementara = {
            tanggal_permintaan: tanggalPermintaan,
            nama_pemohon: namaPegawai.split(' - ')[0], // Ambil nama saja
            nip_pemohon: nipPegawai,
            unit_kerja: unitKerja,
            id_pegawai: selectedPegawaiId,
            keranjangBarang: [...keranjangBarang]
        };
        
        // Tampilkan modal verifikasi 1
        tampilkanModalVerifikasi1();
    });

    // Fungsi untuk menampilkan modal verifikasi 1
    function tampilkanModalVerifikasi1() {
        // Isi data ke modal
        document.getElementById('modal-tanggal').textContent = formatTanggal(dataPermintaanSementara.tanggal_permintaan);
        document.getElementById('modal-jumlah-barang').textContent = dataPermintaanSementara.keranjangBarang.length + ' jenis barang';
        document.getElementById('modal-nama-pemohon').textContent = dataPermintaanSementara.nama_pemohon;
        document.getElementById('modal-unit-kerja').textContent = dataPermintaanSementara.unit_kerja;
        
        // Isi daftar barang
        const daftarBarangElement = document.getElementById('modal-daftar-barang');
        daftarBarangElement.innerHTML = '';
        
        dataPermintaanSementara.keranjangBarang.forEach((barang, index) => {
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50';
            row.innerHTML = `
                <td class="px-4 py-3 text-sm text-center text-gray-700">${index + 1}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${barang.kode}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${barang.nama}</td>
                <td class="px-4 py-3 text-sm text-center text-gray-700">
                    <div class="flex flex-col items-center">
                        <span>${barang.jumlah}</span>
                    </div>
                </td>
                <td class="px-4 py-3 text-sm text-center text-gray-700">${barang.satuan}</td>
            `;
            daftarBarangElement.appendChild(row);
        });
        
        // Tampilkan modal
        const modal = document.getElementById('modal-verifikasi1');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        
        // Event listener untuk klik di luar modal
        modal.addEventListener('click', function(event) {
            if (event.target === this) {
                tutupModalVerifikasi1();
            }
        });
        
        // Fokuskan ke tombol lanjut
        setTimeout(() => {
            const lanjutButton = document.getElementById('lanjut-verifikasi2');
            if (lanjutButton) {
                lanjutButton.focus();
            }
        }, 100);
    }

    // Fungsi untuk menutup modal verifikasi 1
    function tutupModalVerifikasi1() {
        const modal = document.getElementById('modal-verifikasi1');
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        dataPermintaanSementara = null;
        
        // Reset tombol submit ke state normal jika modal ditutup tanpa submit
        if (submitButtonElement) {
            submitButtonElement.disabled = false;
            submitButtonElement.innerHTML = 'Submit Permintaan';
            submitButtonElement = null;
        }
    }

    // Fungsi untuk lanjut ke verifikasi 2
    function lanjutKeVerifikasi2() {
        // Tutup modal 1
        const modal1 = document.getElementById('modal-verifikasi1');
        if (modal1) {
            modal1.classList.add('hidden');
        }
        
        // Isi data ke modal 2
        document.getElementById('modal2-jumlah-barang').textContent = dataPermintaanSementara.keranjangBarang.length + ' jenis barang';
        document.getElementById('modal2-nama-pemohon').textContent = dataPermintaanSementara.nama_pemohon;
        
        // Tampilkan modal 2
        const modal2 = document.getElementById('modal-verifikasi2');
        if (modal2) {
            modal2.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            
            // Event listener untuk klik di luar modal
            modal2.addEventListener('click', function(event) {
                if (event.target === this) {
                    tutupModalVerifikasi2();
                }
            });
            
            // Fokuskan ke tombol submit
            setTimeout(() => {
                const submitButton = document.getElementById('submit-final-permintaan');
                if (submitButton) {
                    submitButton.focus();
                }
            }, 100);
        }
    }

    // Fungsi untuk kembali ke verifikasi 1
    function kembaliKeVerifikasi1() {
        // Tutup modal 2
        const modal2 = document.getElementById('modal-verifikasi2');
        if (modal2) {
            modal2.classList.add('hidden');
        }
        
        // Tampilkan modal 1
        const modal1 = document.getElementById('modal-verifikasi1');
        if (modal1) {
            modal1.classList.remove('hidden');
            
            // Fokuskan ke tombol lanjut
            setTimeout(() => {
                const lanjutButton = document.getElementById('lanjut-verifikasi2');
                if (lanjutButton) {
                    lanjutButton.focus();
                }
            }, 100);
        }
    }

    // Fungsi untuk menutup modal verifikasi 2
    function tutupModalVerifikasi2() {
        const modal = document.getElementById('modal-verifikasi2');
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        dataPermintaanSementara = null;
        
        // Reset tombol submit ke state normal jika modal ditutup tanpa submit
        if (submitButtonElement) {
            submitButtonElement.disabled = false;
            submitButtonElement.innerHTML = 'Submit Permintaan';
            submitButtonElement = null;
        }
    }

    // Fungsi untuk submit permintaan final - REVISI DENGAN RESET TOMBOL
function submitPermintaanFinal() {
    console.log('Submit permintaan final dipanggil');
    console.log('Data sementara:', dataPermintaanSementara);
    
    // Validasi ulang pegawai
    if (!dataPermintaanSementara || !dataPermintaanSementara.id_pegawai) {
        tampilkanToastError('Data pegawai tidak valid');
        tutupModalVerifikasi2();
        return;
    }
    
    // Validasi keranjang barang
    if (!dataPermintaanSementara.keranjangBarang || dataPermintaanSementara.keranjangBarang.length === 0) {
        tampilkanToastError('Tidak ada barang dalam permintaan');
        tutupModalVerifikasi2();
        return;
    }
    
    // Simpan data sementara untuk digunakan nanti
    const tempData = { ...dataPermintaanSementara };
    
    // Tutup modal 2
    const modal2 = document.getElementById('modal-verifikasi2');
    if (modal2) {
        modal2.classList.add('hidden');
    }
    
    // Tampilkan modal loading
    tampilkanModalLoading();
    
    // Disable tombol submit
    if (submitButtonElement) {
        submitButtonElement.disabled = true;
        submitButtonElement.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim...';
    }
    
    // Format data barang sebagai ARRAY untuk Laravel
    // PERBAIKAN: Pastikan struktur data sesuai dengan validasi di controller
    const barangArray = tempData.keranjangBarang.map(item => ({
        id: item.id,
        kode: item.kode,
        nama: item.nama,
        jumlah: parseInt(item.jumlah),
        satuan: item.satuan
    }));
    
    // Kirim request dengan format JSON
    const requestData = {
        _token: csrfToken,
        tanggal_permintaan: tempData.tanggal_permintaan,
        id_pegawai: tempData.id_pegawai,
        barang: barangArray
    };
    
    console.log('Data yang akan dikirim:', requestData);
    
    // Kirim request dengan timeout
    const fetchPromise = fetch('/permintaan/submit', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify(requestData)
    });
    
    // Timeout setelah 10 detik
    const timeoutPromise = new Promise((_, reject) => {
        setTimeout(() => reject(new Error('Timeout setelah 10 detik')), 10000);
    });
    
    // Race antara fetch dan timeout
    Promise.race([fetchPromise, timeoutPromise])
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response received:', data);
        if (data.success) {
            // Tampilkan alert sukses tengah
            tampilkanAlertSuksesTengah();
            
            // RESET TOMBOL SUBMIT KE STATE NORMAL
            if (submitButtonElement) {
                submitButtonElement.disabled = false; // ENABLE KEMBALI
                submitButtonElement.innerHTML = 'Submit Permintaan'; // RESET TEXT
            }
            
            // Tutup modal loading
            tutupModalLoading();
            
            // Reset form
            resetForm();
            
            // Tampilkan modal sukses dengan data respons
            tampilkanModalSukses(tempData, data);
            
            // Clear data sementara
            dataPermintaanSementara = null;
            submitButtonElement = null; // Reset reference juga
            
            // Clear session storage untuk data pegawai
            sessionStorage.removeItem('selected_timkerja');
            sessionStorage.removeItem('selected_pegawai');
            
            // JANGAN hapus session untuk kategori dan search, biarkan user lanjut input
            // sessionStorage.removeItem('kategori_terpilih');
            // sessionStorage.removeItem('search_keyword');
            
        } else {
            throw new Error(data.message || 'Gagal mengirim permintaan');
        }
    })
    .catch(error => {
        console.log('Fetch error atau timeout:', error.message);
        
        // RESET TOMBOL SUBMIT KE STATE NORMAL MESKIPUN ERROR
        if (submitButtonElement) {
            submitButtonElement.disabled = false;
            submitButtonElement.innerHTML = 'Submit Permintaan';
        }
        
        // Tutup modal loading
        tutupModalLoading();
        
        // Tampilkan error
        tampilkanModalError(error.message || 'Terjadi kesalahan saat mengirim permintaan');
        
        // Clear data sementara
        dataPermintaanSementara = null;
        submitButtonElement = null;
    });
}

// Fungsi untuk menampilkan modal sukses - DIPERBAIKI
function tampilkanModalSukses(data, responseData) {
    console.log('Data untuk modal sukses:', data);
    console.log('Response data:', responseData);
    
    // Isi data ke modal sukses
    // Gunakan kode_permintaan dari response
    const kodePermintaan = responseData.kode_permintaan || 
                          responseData.data?.kode ||
                          ('PR-' + new Date().getFullYear() + 
                           String(new Date().getMonth() + 1).padStart(2, '0') + 
                           String(new Date().getDate()).padStart(2, '0') + 
                           '-' + 
                           String(Math.floor(Math.random() * 1000)).padStart(3, '0'));
    
    document.getElementById('modal-sukses-kode').textContent = kodePermintaan;
    document.getElementById('modal-sukses-tanggal').textContent = formatTanggal(data.tanggal_permintaan);
    document.getElementById('modal-sukses-pemohon').textContent = data.nama_pemohon;
    document.getElementById('modal-sukses-jumlah').textContent = data.keranjangBarang.length + ' jenis barang';
    
    // Tampilkan modal sukses
    const modal = document.getElementById('modal-sukses');
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

// Fungsi untuk tutup modal sukses dan redirect
function tutupModalSuksesDanRedirect() {
    const modal = document.getElementById('modal-sukses');
    if (modal) {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
    // Redirect ke status permintaan
    window.location.href = '/permintaan/status';
}

    // Fungsi untuk menampilkan modal loading
    function tampilkanModalLoading() {
        const modal = document.getElementById('modal-loading');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    // Fungsi untuk menutup modal loading
    function tutupModalLoading() {
        const modal = document.getElementById('modal-loading');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Fungsi untuk menampilkan modal error
    function tampilkanModalError(pesanError) {
        // Isi pesan error
        document.getElementById('modal-error-pesan').textContent = pesanError;
        
        // Tampilkan modal error
        const modal = document.getElementById('modal-error');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        
        // Tambahkan event listener untuk klik di luar modal
        modal.addEventListener('click', function(event) {
            if (event.target === this) {
                tutupModalError();
            }
        });
        
        // Fokuskan ke tombol tutup
        setTimeout(() => {
            const closeButton = modal.querySelector('button[onclick="tutupModalError()"]');
            if (closeButton) {
                closeButton.focus();
            }
        }, 100);
    }

    // Fungsi untuk menutup modal error
    function tutupModalError() {
        const modal = document.getElementById('modal-error');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Fungsi untuk format tanggal
    function formatTanggal(tanggal) {
        const date = new Date(tanggal);
        return date.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    // ===============================
    // FUNGSI BANTUAN LAINNYA
    // ===============================

    // Reset form
    function resetForm() {
        // Reset tanggal ke hari ini
        document.getElementById('tanggal-permintaan').valueAsDate = new Date();
        
        // Reset keranjang barang
        keranjangBarang = [];
        updateTabelPermintaan();
        
        // Reset submit button
        validateSubmitButton();
        
        // Reset form barang
        document.getElementById('kategori-barang').value = '';
        document.getElementById('search-barang').value = '';
        document.getElementById('search-barang').disabled = true;
        hideDaftarBarang();
        document.getElementById('form-jumlah').classList.add('hidden');
        
        // Clear session storage untuk kategori
        kategoriSaatIni = '';
        searchKeyword = '';
        sessionStorage.removeItem('kategori_terpilih');
        sessionStorage.removeItem('search_keyword');
    }

    // Validasi tombol submit
    function validateSubmitButton() {
        const submitBtn = document.getElementById('submit-permintaan');
        const adaBarangMelebihiStok = keranjangBarang.some(barang => barang.jumlah > barang.stock);
        
        submitBtn.disabled = !selectedPegawaiId || 
                            keranjangBarang.length === 0 || 
                            adaBarangMelebihiStok;
    }

    // Update tabel permintaan dengan indikator stok
    function updateTabelPermintaan() {
        const tbody = document.getElementById('tabel-permintaan');
        const emptyState = document.getElementById('empty-state');
        
        // Selalu clear tbody terlebih dahulu
        tbody.innerHTML = '';
        
        if (keranjangBarang.length > 0) {
            // Buat row untuk setiap barang
            keranjangBarang.forEach((barang, index) => {
                const melebihiStok = barang.jumlah > barang.stock;
                const kelasRow = melebihiStok ? 
                    'border-b border-red-200 bg-red-50 hover:bg-red-100' : 
                    'border-b border-gray-200 hover:bg-gray-50';
                
                const row = document.createElement('tr');
                row.className = kelasRow;
                row.innerHTML = `
                    <td class="px-6 py-4 text-sm text-gray-700">${barang.kode}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        <div class="flex items-center">
                            <span>${barang.nama}</span>
                            ${melebihiStok ? 
                                '<span class="ml-2 text-xs text-red-600 bg-red-100 px-2 py-1 rounded">Melebihi stok!</span>' : 
                                ''
                            }
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex flex-col">
                            <span class="${melebihiStok ? 'text-red-600 font-medium' : 'text-gray-700'}">${barang.jumlah}</span>
                            <span class="text-xs text-gray-500">Stok tersedia</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">${barang.satuan}</td>
                    <td class="px-6 py-4 text-sm">
                        <button type="button" class="text-red-600 hover:text-red-800 hapus-barang" data-index="${index}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
                
                // Tambah event listener untuk tombol hapus
                const hapusBtn = row.querySelector('.hapus-barang');
                hapusBtn.addEventListener('click', function() {
                    hapusBarangDariKeranjang(index);
                });
            });
            
            // Sembunyikan empty state
            emptyState.style.display = 'none';
            
            // Validasi tombol submit
            validateSubmitButton();
            
        } else {
            // Tampilkan empty state
            emptyState.style.display = '';
            tbody.appendChild(emptyState);
            
            // Validasi tombol submit
            validateSubmitButton();
        }
    }

    // Fungsi untuk hapus barang dari keranjang
    function hapusBarangDariKeranjang(index) {
        // Konfirmasi sebelum hapus
        const barang = keranjangBarang[index];
        if (!confirm(`Apakah Anda yakin ingin menghapus "${barang.nama}" dari daftar permintaan?`)) {
            return;
        }
        
        // Hapus dari array
        keranjangBarang.splice(index, 1);
        
        // Update tabel
        updateTabelPermintaan();
        
        // Tampilkan toast sukses
        tampilkanToastSukses(`"${barang.nama}" berhasil dihapus dari daftar permintaan`);
    }

    // Fungsi untuk menampilkan toast sukses
    function tampilkanToastSukses(pesan) {
        const toast = document.createElement('div');
        toast.className = 'fixed top-4 right-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg shadow-lg z-50 flex items-center animate-slideIn';
        toast.innerHTML = `
            <div class="flex items-center">
                <div class="flex-shrink-0 mr-3">
                    <i class="fas fa-check-circle text-green-500"></i>
                </div>
                <div>
                    <p class="text-sm">${pesan}</p>
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Hapus toast setelah 3 detik
        setTimeout(() => {
            toast.classList.remove('animate-slideIn');
            toast.classList.add('animate-slideOut');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }

    // Fungsi untuk menampilkan toast error
    function tampilkanToastError(pesan) {
        const toast = document.createElement('div');
        toast.className = 'fixed top-4 right-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg shadow-lg z-50 flex items-center animate-slideIn';
        toast.innerHTML = `
            <div class="flex items-center">
                <div class="flex-shrink-0 mr-3">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                </div>
                <div>
                    <p class="text-sm">${pesan}</p>
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Hapus toast setelah 3 detik
        setTimeout(() => {
            toast.classList.remove('animate-slideIn');
            toast.classList.add('animate-slideOut');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }

    // Tambahkan CSS untuk animasi toast
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        .animate-slideIn {
            animation: slideIn 0.3s ease-out forwards;
        }
        .animate-slideOut {
            animation: slideOut 0.3s ease-in forwards;
        }
    `;
    document.head.appendChild(style);

    // Event listener untuk clear state saat halaman akan di-unload
    window.addEventListener('beforeunload', function() {
        // Opsional: bisa hapus sessionStorage jika ingin reset total
        // sessionStorage.removeItem('selected_timkerja');
        // sessionStorage.removeItem('selected_pegawai');
    });
}); 