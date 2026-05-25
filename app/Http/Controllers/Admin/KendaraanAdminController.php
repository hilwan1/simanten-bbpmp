<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\JenisKendaraan;
use App\Models\Supir;

class KendaraanAdminController extends Controller
{
    /**
     * Tampilkan halaman Data Kendaraan atau Data Supir
     */
    public function index(Request $request)
    {
        // ===============================
        // CHECK VIEW MODE (KENDARAAN ATAU SUPIR)
        // ===============================
        $viewMode = $request->get('view', 'kendaraan'); // default ke kendaraan
        
        if ($viewMode === 'supir') {
            // ===============================
            // TAMPILAN DAFTAR SUPIR
            // ===============================
            $query = Supir::query();
            
            // Search supir berdasarkan nama atau ID
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama_supir', 'like', "%{$search}%")
                      ->orWhere('id_supir', 'like', "%{$search}%");
                });
            }
            
            // Pagination untuk supir
            $supir = $query->orderBy('nama_supir')->paginate(10);
            
            // Ambil jenis kendaraan untuk filter (jika masih diperlukan di view)
            $jenisKendaraan = JenisKendaraan::orderBy('nama_jenis')->get();
            
            return view('admin.datakendaraan', compact(
                'supir',
                'jenisKendaraan',
                'viewMode'
            ));
            
        } else {
            // ===============================
            // TAMPILAN DAFTAR KENDARAAN (DEFAULT)
            // ===============================
            $query = Kendaraan::with('jenis');

            // SEARCH: nama kendaraan / plat
            if ($request->filled('search')) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('nama_kendaraan', 'like', "%{$search}%")
                    ->orWhere('plat_nomor', 'like', "%{$search}%");
                });
            }

            // FILTER: jenis kendaraan (ID)
            if ($request->filled('jenis')) {
                $query->where('id_jenis', $request->jenis);
            }

            // Pagination
            $kendaraan = $query
                ->orderBy('nama_kendaraan')
                ->paginate(10)
                ->withQueryString();

            // Ambil jenis kendaraan untuk filter
            $jenisKendaraan = JenisKendaraan::orderBy('nama_jenis')->get();

            return view('admin.datakendaraan', compact(
                'kendaraan',
                'jenisKendaraan',
                'viewMode'
            ));
        }
    }

    /**
     * Simpan data kendaraan baru atau supir baru
     */
    public function store(Request $request)
    {
        // ===============================
        // CEK JIKA MENYIMPAN SUPIR BARU
        // ===============================
        if ($request->has('type') && $request->type === 'supir') {
            $request->validate([
                'id_supir' => 'required|string|max:20|unique:supir,id_supir',
                'nama_supir' => 'required|string|max:100',
            ]);
            
            try {
                Supir::create([
                    'id_supir' => $request->id_supir,
                    'nama_supir' => $request->nama_supir,
                ]);
                
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Supir berhasil ditambahkan'
                    ]);
                }
                
                return redirect()
                    ->route('admin.kendaraan.index', ['view' => 'supir'])
                    ->with('success', 'Supir berhasil ditambahkan');
                    
            } catch (\Exception $e) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal menambahkan supir: ' . $e->getMessage()
                    ], 422);
                }
                
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['error' => 'Gagal menambahkan supir: ' . $e->getMessage()]);
            }
        }
        
        // ===============================
        // SIMPAN KENDARAAN BARU (DEFAULT)
        // ===============================
        $request->validate([
            'nama_kendaraan' => 'required|string|max:100',
            'plat_nomor'     => 'required|string|max:20|unique:kendaraan,plat_nomor',
            'id_jenis'       => 'required|exists:jenis_kendaraan,id_jenis',
            'status'         => 'required|boolean',
        ]);

        try {
            Kendaraan::create([
                'nama_kendaraan' => $request->nama_kendaraan,
                'plat_nomor'     => $request->plat_nomor,
                'id_jenis'       => $request->id_jenis,
                'status'         => $request->status,
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Kendaraan berhasil ditambahkan'
                ]);
            }

            return redirect()
                ->route('admin.kendaraan.index')
                ->with('success', 'Kendaraan berhasil ditambahkan');
                
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menambahkan kendaraan: ' . $e->getMessage()
                ], 422);
            }
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Gagal menambahkan kendaraan: ' . $e->getMessage()]);
        }
    }

    /**
     * Tampilkan form edit kendaraan atau supir (untuk AJAX)
     */
    public function edit($id)
    {
        try {
            // Cek apakah ini request untuk edit supir
            if (request()->has('type') && request()->type === 'supir') {
                $supir = Supir::findOrFail($id);
                
                return response()->json([
                    'success' => true,
                    'data' => [
                        'id_supir' => $supir->id_supir,
                        'nama_supir' => $supir->nama_supir
                    ]
                ]);
            }
            
            // Default: edit kendaraan
            $kendaraan = Kendaraan::with('jenis')->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id_kendaraan' => $kendaraan->id_kendaraan,
                    'nama_kendaraan' => $kendaraan->nama_kendaraan,
                    'plat_nomor' => $kendaraan->plat_nomor,
                    'id_jenis' => $kendaraan->id_jenis,
                    'status' => $kendaraan->status,
                    'nama_jenis' => $kendaraan->jenis->nama_jenis ?? null
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update data kendaraan atau supir
     */
    public function update(Request $request, $id)
    {
        try {
            // ===============================
            // CEK JIKA UPDATE SUPIR
            // ===============================
            if ($request->has('type') && $request->type === 'supir') {
                $validated = $request->validate([
                    'id_supir' => 'required|string|max:20|unique:supir,id_supir,' . $id . ',id_supir',
                    'nama_supir' => 'required|string|max:100',
                ]);
                
                $supir = Supir::findOrFail($id);
                $supir->update($validated);
                
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Data supir berhasil diperbarui'
                    ]);
                }
                
                return redirect()
                    ->route('admin.kendaraan.index', ['view' => 'supir'])
                    ->with('success', 'Data supir berhasil diperbarui');
            }
            
            // ===============================
            // UPDATE KENDARAAN (DEFAULT)
            // ===============================
            $validated = $request->validate([
                'nama_kendaraan' => 'required|string|max:100',
                'plat_nomor'     => 'required|string|max:20|unique:kendaraan,plat_nomor,' . $id . ',id_kendaraan',
                'id_jenis'       => 'required|exists:jenis_kendaraan,id_jenis',
                'status'         => 'required|boolean',
            ]);

            $kendaraan = Kendaraan::findOrFail($id);
            $kendaraan->update($validated);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data kendaraan berhasil diperbarui',
                    'data' => $kendaraan->load('jenis')
                ]);
            }

            return redirect()
                ->route('admin.kendaraan.index')
                ->with('success', 'Data kendaraan berhasil diperbarui');
                
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui data: ' . $e->getMessage()
                ], 422);
            }
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Gagal memperbarui data: ' . $e->getMessage()]);
        }
    }

    /**
     * Hapus data kendaraan atau supir
     */
    public function destroy($id)
    {
        try {
            // Cek apakah ini request untuk hapus supir
            if (request()->has('type') && request()->type === 'supir') {
                $supir = Supir::findOrFail($id);
                $namaSupir = $supir->nama_supir;
                $supir->delete();

                if (request()->ajax() || request()->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => "Supir '{$namaSupir}' berhasil dihapus"
                    ]);
                }

                return redirect()
                    ->route('admin.kendaraan.index', ['view' => 'supir'])
                    ->with('success', "Supir '{$namaSupir}' berhasil dihapus");
            }
            
            // Default: hapus kendaraan
            $kendaraan = Kendaraan::findOrFail($id);
            $namaKendaraan = $kendaraan->nama_kendaraan;
            $kendaraan->delete();

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Kendaraan '{$namaKendaraan}' berhasil dihapus"
                ]);
            }

            return redirect()
                ->route('admin.kendaraan.index')
                ->with('success', "Kendaraan '{$namaKendaraan}' berhasil dihapus");
                
        } catch (\Exception $e) {
            // Cek jika ada constraint foreign key (relasi dengan tabel lain)
            if (str_contains($e->getMessage(), 'foreign key constraint')) {
                $errorMessage = 'Data tidak dapat dihapus karena masih digunakan di transaksi lain.';
            } else {
                $errorMessage = $e->getMessage();
            }
            
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 422);
            }
            
            $redirectRoute = request()->has('type') && request()->type === 'supir' 
                ? route('admin.kendaraan.index', ['view' => 'supir'])
                : route('admin.kendaraan.index');
                
            return redirect($redirectRoute)
                ->with('error', $errorMessage);
        }
    }

    /**
     * API untuk mendapatkan data supir (optional, untuk autocomplete dll)
     */
    public function getSupirList(Request $request)
    {
        $query = Supir::query();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_supir', 'like', "%{$search}%")
                  ->orWhere('id_supir', 'like', "%{$search}%");
            });
        }
        
        $supir = $query->orderBy('nama_supir')->limit(20)->get();
        
        return response()->json([
            'success' => true,
            'data' => $supir
        ]);
    }

    /**
     * API untuk mendapatkan data kendaraan (optional, untuk autocomplete dll)
     */
    public function getKendaraanList(Request $request)
    {
        $query = Kendaraan::with('jenis');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kendaraan', 'like', "%{$search}%")
                  ->orWhere('plat_nomor', 'like', "%{$search}%");
            });
        }
        
        // Filter hanya kendaraan aktif
        if ($request->filled('aktif_only') && $request->aktif_only == 'true') {
            $query->where('status', true);
        }
        
        $kendaraan = $query->orderBy('nama_kendaraan')->limit(20)->get();
        
        return response()->json([
            'success' => true,
            'data' => $kendaraan
        ]);
    }

    /**
     * Validasi ID Supir unik (untuk AJAX validation)
     */
    public function validateIdSupir(Request $request)
    {
        $request->validate([
            'id_supir' => 'required|string|max:20'
        ]);
        
        $exists = Supir::where('id_supir', $request->id_supir)->exists();
        
        if ($exists) {
            return response()->json([
                'valid' => false,
                'message' => 'ID Supir sudah digunakan'
            ]);
        }
        
        return response()->json([
            'valid' => true,
            'message' => 'ID Supir tersedia'
        ]);
    }

    /**
     * Validasi Plat Nomor unik (untuk AJAX validation)
     */
    public function validatePlatNomor(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|string|max:20'
        ]);
        
        $query = Kendaraan::where('plat_nomor', $request->plat_nomor);
        
        // Exclude current record when editing
        if ($request->filled('exclude_id')) {
            $query->where('id_kendaraan', '!=', $request->exclude_id);
        }
        
        $exists = $query->exists();
        
        if ($exists) {
            return response()->json([
                'valid' => false,
                'message' => 'Plat nomor sudah digunakan'
            ]);
        }
        
        return response()->json([
            'valid' => true,
            'message' => 'Plat nomor tersedia'
        ]);
    }
}