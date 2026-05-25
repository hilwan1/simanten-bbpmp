<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permintaan;
use App\Models\RiwayatPermintaan;
use App\Models\User;
use App\Models\Pegawai;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RiwayatAdminPermintaanController extends Controller
{
    /**
     * Menampilkan halaman daftar riwayat permintaan (diterima & ditolak)
     */
    public function index(Request $request)
    {
        // Query dasar untuk permintaan dengan status diterima/ditolak/diinput
        $query = Permintaan::whereIn('status', ['diterima', 'ditolak', 'diinput'])
            ->with(['pegawai', 'detail.barang'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan tanggal mulai
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }

        // Filter berdasarkan tanggal akhir
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        // Filter search global (kode permintaan atau nama pegawai)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_permintaan', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%")
                  ->orWhereHas('pegawai', function ($userQuery) use ($search) {
                      $userQuery->where('nama_lengkap', 'like', "%{$search}%");
                  });
            });
        }

        // Paginate dengan tetap mempertahankan filter
        $riwayat = $query->paginate(10)->withQueryString();

        // Ambil status dari tabel riwayat_permintaan
        $dokumen_status = RiwayatPermintaan::pluck('status', 'kode_permintaan')->toArray();

        return view('admin.riwayat_permintaan', compact('riwayat', 'dokumen_status'));
    }

   public function simpanDokumen(Request $request)
{
    \Log::info('=== SIMPAN DOKUMEN START ===');
    \Log::info('Request Data:', $request->all());
    
    try {
        $request->validate([
            'kode_permintaan' => 'required|exists:permintaan,kode_permintaan',
            'nomor_dokumen' => 'required|numeric',
        ]);

        // ✅ Ambil data permintaan (yang punya id_pegawai)
        $permintaan = Permintaan::where('kode_permintaan', $request->kode_permintaan)
            ->with('pegawai') // Load relasi ke tabel pegawai
            ->firstOrFail();

        \Log::info('Permintaan ditemukan:', [
            'kode' => $permintaan->kode_permintaan,
            'id_pegawai' => $permintaan->id_pegawai,
            'status' => $permintaan->status
        ]);

        // Cek duplikasi
        if (RiwayatPermintaan::where('kode_permintaan', $request->kode_permintaan)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen untuk permintaan ini sudah pernah diinput.'
            ], 400);
        }

        // ✅ Simpan ke riwayat_permintaan dengan id_pegawai dari TABEL PEGAWAI
        $riwayat = RiwayatPermintaan::create([
            'kode_permintaan' => $request->kode_permintaan,
            'id_pegawai'      => $permintaan->id_pegawai, // ✅ Dari tabel pegawai
            'nomor_dokumen'   => $request->nomor_dokumen,
            'status'          => 'diinput',
        ]);

        \Log::info('Riwayat berhasil dibuat:', $riwayat->toArray());

        // Update status permintaan
        $permintaan->update(['status' => 'diinput']);

        \Log::info('Status permintaan diupdate ke: diinput');

        return response()->json([
            'success' => true,
            'message' => 'Nomor dokumen berhasil disimpan dan status permintaan diperbarui.'
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal: ' . implode(', ', $e->errors()['nomor_dokumen'] ?? ['Data tidak valid'])
        ], 422);
        
    } catch (\Exception $e) {
        \Log::error('Error simpan dokumen:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
        ], 500);
    }
}

    public function print($kode)
    {
        // Ambil data permintaan beserta relasinya
        $permintaan = Permintaan::where('kode_permintaan', $kode)
        ->with(['Pegawai', 'detail.barang', 'riwayat'])
        ->firstOrFail();

        // Load template Blade menjadi PDF
        $pdf = PDF::loadView('admin.print', compact('permintaan'))
            ->setPaper('A4', 'portrait');

        // Tampilkan dalam browser
        return $pdf->stream("Formulir_Permintaan_{$kode}.pdf");
    }
}