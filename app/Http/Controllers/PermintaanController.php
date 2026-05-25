<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Pegawai;
use App\Models\TimKerja;
use App\Models\Permintaan;
use App\Models\DetailPermintaan;
use Carbon\Carbon;

class PermintaanController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::all();
        $timKerja = TimKerja::all();
        
        // Ambil data dari session jika ada
        $selectedTimKerja = $request->session()->get('selected_timker');
        $selectedPegawai = $request->session()->get('selected_pegawai');
        
        // Nama role yang berhak menjadi PJ Permintaan Barang
        $rolePJ = 'PJ Permintaan Barang';

        $pegawai = collect();
        if ($selectedTimKerja) {
            $pegawai = Pegawai::where('id_timker', $selectedTimKerja)
                ->whereHas('roles', function($q) use ($rolePJ) {
                    $q->where('nama_role', $rolePJ);
                })
                ->get();
        }

        return view('permintaan.permintaan', compact('kategori', 'timKerja', 'pegawai', 'selectedTimKerja', 'selectedPegawai'));
    }
    
    // API untuk mendapatkan pegawai berdasarkan tim kerja (hanya yang punya role PJ Permintaan Barang)
    public function getPegawaiByTimKerja($id_timker)
    {
        $rolePJ = 'PJ Permintaan Barang';

        $pegawai = Pegawai::where('id_timker', $id_timker)
            ->whereHas('roles', function($q) use ($rolePJ) {
                $q->where('nama_role', $rolePJ);
            })
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pegawai,
            'count' => $pegawai->count()
        ]);
    }

    // API untuk mendapatkan data pegawai yang dipilih
    public function getPegawaiData($id_pegawai)
    {
        $pegawai = Pegawai::with('timKerja')->find($id_pegawai);
        
        if (!$pegawai) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai tidak ditemukan'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'nama_lengkap' => $pegawai->nama_lengkap,
                'nip' => $pegawai->nip,
                'email' => $pegawai->email,
                'no_hp' => $pegawai->no_hp,
                'tim_kerja' => $pegawai->timKerja->nama_timker ?? 'Tidak diketahui'
            ]
        ]);
    }

    // Simpan pilihan tim kerja dan pegawai ke session
    public function setSessionData(Request $request)
    {
        $request->validate([
            'id_timker' => 'required|exists:timker,id_timker',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai'
        ]);
        
        $request->session()->put('selected_timker', $request->id_timker);
        $request->session()->put('selected_pegawai', $request->id_pegawai);
        
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan'
        ]);
    }

    // API untuk mendapatkan barang berdasarkan kategori
    public function getBarangByKategori($id_kategori)
    {
        $barang = Barang::where('id_kategori', $id_kategori)->get();
        
        return response()->json([
            'success' => true,
            'data' => $barang
        ]);
    }
    
    // API untuk search barang
    public function searchBarang(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');
        
        $query = Barang::query();
        
        if ($kategori) {
            $query->where('id_kategori', $kategori);
        }
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $search . '%');
            });
        }
        
        $barang = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $barang
        ]);
    }

public function submitPermintaan(Request $request)
{
    \Log::info('=== SUBMIT PERMINTAAN DIPANGGIL ===');
    
    $request->validate([
        'tanggal_permintaan' => 'required|date',
        'barang' => 'required|array|min:1',
        'barang.*.kode' => 'required|string|exists:barang,kode_barang',
        'barang.*.jumlah' => 'required|integer|min:1',
        'id_pegawai' => 'required|exists:pegawai,id_pegawai'
    ]);

    try {
        DB::beginTransaction();

        // 1. GENERATE KODE MANUAL KARENA KOLOM TIDAK AUTO_INCREMENT
        // Cari kode terakhir
        $lastPermintaan = Permintaan::orderBy('kode_permintaan', 'desc')->first();
        $lastKode = $lastPermintaan ? $lastPermintaan->kode_permintaan : 0;
        $nextKode = $lastKode + 1;
        
        // 2. SIMPAN PERMINTAAN DENGAN KODE MANUAL
        $permintaan = new Permintaan();
        $permintaan->kode_permintaan = $nextKode; // Isi manual
        $permintaan->id_pegawai = $request->id_pegawai;
        $permintaan->tanggal = $request->tanggal_permintaan;
        $permintaan->total_barang = count($request->barang);
        $permintaan->status = 'diproses';
        $permintaan->keterangan = 'Permintaan baru dibuat';
        $permintaan->save();
        
        // 3. GENERATE KODE DISPLAY UNTUK DITAMPILKAN
        $kodeDisplay = 'PR-' . str_pad($nextKode, 3, '0', STR_PAD_LEFT);
        
        \Log::info('Kode Permintaan: ' . $nextKode . ', Kode Display: ' . $kodeDisplay);
        
        // 4. SIMPAN DETAIL PERMINTAAN
        foreach ($request->barang as $item) {
            DetailPermintaan::create([
                'kode_permintaan' => $nextKode, // Gunakan kode integer yang sama
                'kode_barang' => $item['kode'],
                'jumlah' => $item['jumlah']
            ]);
            
            \Log::info('Detail disimpan - Kode Barang: ' . $item['kode'] . ', Jumlah: ' . $item['jumlah']);
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Permintaan berhasil disimpan!',
            'kode_display' => $kodeDisplay, // Kirim kode display ke frontend
            'kode_permintaan' => $nextKode, // Kirim juga kode asli (integer)
            'data' => [
                'kode_display' => $kodeDisplay,
                'kode_permintaan' => $nextKode,
                'tanggal' => $permintaan->tanggal,
                'total_barang' => $permintaan->total_barang,
                'status' => $permintaan->status
            ]
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        
        \Log::error('Error submit permintaan: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
        ], 500);
    }
}

    // Method untuk melihat status permintaan berdasarkan pegawai
    public function statusPermintaan(Request $request)
    {
        // Ambil dari session atau request
        $id_pegawai = $request->session()->get('selected_pegawai') ?? $request->input('id_pegawai');
        
        if (!$id_pegawai) {
            // Tampilkan form untuk memilih pegawai terlebih dahulu
            $timKerja = TimKerja::all();
            return view('permintaan.status-select', compact('timKerja'));
        }
        
        $pegawai = Pegawai::find($id_pegawai);
        
        $query = Permintaan::where('id_pegawai', $id_pegawai)
            ->where('status', 'diproses')
            ->with(['detailPermintaan' => function($query) {
                $query->with('barang');
            }, 'pegawai'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->has('filter_status') && $request->filter_status) {
            $query->where('status', $request->filter_status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('filter_tanggal_dari') && $request->filter_tanggal_dari) {
            $query->whereDate('tanggal', '>=', $request->filter_tanggal_dari);
        }
        
        if ($request->has('filter_tanggal_sampai') && $request->filter_tanggal_sampai) {
            $query->whereDate('tanggal', '<=', $request->filter_tanggal_sampai);
        }

        $permintaan = $query->paginate(10);

        // Hitung statistik
        $totalDiproses = Permintaan::where('id_pegawai', $id_pegawai)
            ->where('status', 'diproses')
            ->count();
        
        $diterimaCount = Permintaan::where('id_pegawai', $id_pegawai)
            ->where('status', 'diterima')
            ->orWhere('status', 'diinput')
            ->count();
        
        $ditolakCount = Permintaan::where('id_pegawai', $id_pegawai)
            ->where('status', 'ditolak')
            ->count();

        // Jika request AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $permintaan->items(),
                'current_page' => $permintaan->currentPage(),
                'last_page' => $permintaan->lastPage(),
                'total' => $permintaan->total(),
                'per_page' => $permintaan->perPage(),
                'from' => $permintaan->firstItem(),
                'to' => $permintaan->lastItem(),
                'statistics' => [
                    'diproses' => $totalDiproses,
                    'diterima' => $diterimaCount,
                    'ditolak' => $ditolakCount
                ]
            ]);
        }

        return view('permintaan.status', compact('permintaan', 'pegawai'));
    }

    // Method untuk melihat riwayat permintaan
    public function riwayatPermintaan(Request $request)
    {
        // Ambil dari session atau request
        $id_pegawai = $request->session()->get('selected_pegawai') ?? $request->input('id_pegawai');
        
        if (!$id_pegawai) {
            // Tampilkan form untuk memilih pegawai terlebih dahulu
            $timKerja = TimKerja::all();
            return view('permintaan.riwayat-select', compact('timKerja'));
        }
        
        $pegawai = Pegawai::find($id_pegawai);
        
        $query = Permintaan::where('id_pegawai', $id_pegawai)
            ->whereIn('status', ['diterima', 'ditolak', 'diinput'])
            ->with(['detailPermintaan' => function($query) {
                $query->with('barang');
            }, 'pegawai'])
            ->orderBy('tanggal', 'desc');

        // Filter berdasarkan status
        if ($request->has('filter_status') && $request->filter_status) {
            $statusMapping = [
                'approved' => 'diterima',
                'rejected' => 'ditolak'
            ];
            
            if (isset($statusMapping[$request->filter_status])) {
                $filterStatus = $statusMapping[$request->filter_status];
                
                if ($filterStatus === 'diterima') {
                    $query->where(function($q) {
                        $q->where('status', 'diterima')
                        ->orWhere('status', 'diinput');
                    });
                } else {
                    $query->where('status', $filterStatus);
                }
            }
        }

        // Filter berdasarkan tanggal
        if ($request->has('filter_tanggal_dari') && $request->filter_tanggal_dari) {
            $query->whereDate('tanggal', '>=', $request->filter_tanggal_dari);
        }
        
        if ($request->has('filter_tanggal_sampai') && $request->filter_tanggal_sampai) {
            $query->whereDate('tanggal', '<=', $request->filter_tanggal_sampai);
        }

        $riwayat = $query->paginate(10);

        // Hitung statistik
        $totalData = Permintaan::where('id_pegawai', $id_pegawai)
            ->whereIn('status', ['diterima', 'ditolak', 'diinput'])
            ->count();
        
        $diterimaCount = Permintaan::where('id_pegawai', $id_pegawai)
            ->where(function($q) {
                $q->where('status', 'diterima')
                ->orWhere('status', 'diinput');
            })
            ->count();
        
        $ditolakCount = Permintaan::where('id_pegawai', $id_pegawai)
            ->where('status', 'ditolak')
            ->count();

        // Jika request AJAX
        if ($request->ajax()) {
            $formattedData = $riwayat->map(function($item) {
                $totalItem = $item->detailPermintaan->sum('jumlah');
                
                $displayStatus = $item->status;
                if ($item->status === 'diinput') {
                    $displayStatus = 'diterima';
                }
                
                return [
                    'id' => $item->kode_permintaan,
                    'kode_referensi' => 'PR-' . Carbon::parse($item->tanggal)->format('Ym') . '-' . str_pad($item->kode_permintaan, 4, '0', STR_PAD_LEFT),
                    'tanggal' => $item->tanggal,
                    'jumlah_barang' => $item->total_barang,
                    'total_item' => $totalItem,
                    'status' => $displayStatus,
                    'status_asli' => $item->status,
                    'keterangan' => $item->keterangan ?? 'Tidak ada keterangan',
                    'nama_pemohon' => $item->pegawai->nama_lengkap ?? 'Tidak diketahui',
                    'nip' => $item->pegawai->nip ?? '-',
                    'email' => $item->pegawai->email ?? '-',
                    'barang' => $item->detailPermintaan->map(function($detail) {
                        return [
                            'kode' => $detail->kode_barang,
                            'nama' => $detail->barang->nama_barang ?? 'Tidak diketahui',
                            'jumlah' => $detail->jumlah,
                            'satuan' => $detail->barang->satuan ?? '-'
                        ];
                    })
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'current_page' => $riwayat->currentPage(),
                'last_page' => $riwayat->lastPage(),
                'total' => $riwayat->total(),
                'per_page' => $riwayat->perPage(),
                'from' => $riwayat->firstItem(),
                'to' => $riwayat->lastItem(),
                'statistics' => [
                    'total' => $totalData,
                    'diterima' => $diterimaCount,
                    'ditolak' => $ditolakCount
                ]
            ]);
        }

        return view('permintaan.riwayat', compact('riwayat', 'pegawai'));
    }

    // Method untuk daftar barang (tanpa login)
    public function daftarBarang(Request $request)
    {
        $kategori = Kategori::all();
        
        $query = Barang::with('kategori')
            ->orderBy('nama_barang', 'asc');

        // Filter berdasarkan kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }

        // Filter berdasarkan status ketersediaan
        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            if ($request->status === 'tersedia') {
                $query->where('stock', '>', 0);
            } elseif ($request->status === 'tidak_tersedia') {
                $query->where('stock', '<=', 0);
            }
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%')
                ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
            });
        }

        $barang = $query->paginate(12);
        
        // Hitung statistik
        $totalBarang = Barang::count();
        $barangTersedia = Barang::where('stock', '>', 0)->count();
        $barangTidakTersedia = Barang::where('stock', '<=', 0)->count();

        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'success' => true,
                'data' => $barang->items(),
                'current_page' => $barang->currentPage(),
                'last_page' => $barang->lastPage(),
                'total' => $barang->total(),
                'per_page' => $barang->perPage(),
                'from' => $barang->firstItem(),
                'to' => $barang->lastItem(),
                'statistics' => [
                    'total' => $totalBarang,
                    'tersedia' => $barangTersedia,
                    'tidak_tersedia' => $barangTidakTersedia
                ]
            ]);
        }

        return view('barang.daftar', compact('barang', 'kategori', 'totalBarang', 'barangTersedia', 'barangTidakTersedia'));
    }

    // API untuk mendapatkan daftar barang
    public function getDaftarBarang(Request $request)
    {
        $query = Barang::with('kategori')
            ->orderBy('nama_barang', 'asc');

        // Filter berdasarkan kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%')
                ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
            });
        }

        $barang = $query->get();

        return response()->json([
            'success' => true,
            'data' => $barang->map(function($item) {
                return [
                    'kode_barang' => $item->kode_barang,
                    'nama_barang' => $item->nama_barang,
                    'satuan' => $item->satuan,
                    'status' => $item->stock > 0 ? 'Tersedia' : 'Tidak Tersedia',
                    'kategori' => $item->kategori->nama_kategori ?? 'Tidak diketahui',
                    'warna_status' => $item->stock > 0 ? 'green' : 'red'
                ];
            })
        ]);
    }

}