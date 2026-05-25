<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Permintaan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\StatusPermintaanMail;
use Illuminate\Support\Facades\Validator;




class PermintaanAdminController extends Controller
{
   public function index(Request $request)
    {
        // Query dasar untuk permintaan dengan status diproses
        $query = Permintaan::with(['pegawai.timKerja', 'detail.barang'])
            ->where('status', 'diproses')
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

        // Filter search global (kode permintaan, nama pegawai, atau unit kerja)
        if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('kode_permintaan', 'like', "%{$search}%")
              ->orWhereHas('pegawai', function ($userQuery) use ($search) {
                  $userQuery->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhereHas('timKerja', function ($timQuery) use ($search) {
                                $timQuery->where('nama_timker', 'like', "%{$search}%");
                            });
              });
        });
        }

        // Paginate dengan tetap mempertahankan filter
        $permintaan = $query->paginate(10)->withQueryString();

        $barangList = Barang::select('kode_barang','nama_barang', 'stock')->get();

        return view('admin.permintaan', compact('permintaan', 'barangList'));
    }

   public function update(Request $request)
    {
        $request->validate([
            'kode_permintaan' => 'required|exists:permintaan,kode_permintaan',
            'keterangan' => 'nullable|string|max:255', // Biarkan nullable saja
            'barang' => 'required|array|min:1',
            'barang.*.nama' => 'required|string|exists:barang,nama_barang',
            'barang.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $permintaan = Permintaan::where('kode_permintaan', $request->kode_permintaan)->first();

            if (!$permintaan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permintaan tidak ditemukan.'
                ], 404);
            }

            // ✅ VALIDASI DAN HITUNG TOTAL JUMLAH
            $barangMap = [];
            
            foreach ($request->barang as $item) {
                $barang = Barang::where('nama_barang', $item['nama'])->first();

                if (!$barang) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Barang "' . $item['nama'] . '" tidak ditemukan'
                    ], 422);
                }

                // Validasi stok jika diperlukan
                // if ($barang->stock < $item['jumlah']) {
                //     DB::rollBack();
                //     return response()->json([
                //         'success' => false,
                //         'message' => 'Stok barang "' . $item['nama'] . '" tidak mencukupi. Stok tersedia: ' . $barang->stock
                //     ], 422);
                // }

                $barangMap[] = [
                    'kode_permintaan' => $permintaan->kode_permintaan,
                    'kode_barang'     => $barang->kode_barang,
                    'jumlah'          => $item['jumlah'],
                ];
            }

            // ✅ UPDATE KETERANGAN (bisa null)
            $permintaan->update([
                'keterangan' => $request->keterangan ?: null // Jika kosong, set null
            ]);

            // ✅ HAPUS DETAIL LAMA
            $permintaan->detail()->delete();

            // ✅ INSERT DETAIL BARU
            foreach ($barangMap as $detail) {
                $permintaan->detail()->create($detail);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data permintaan berhasil diperbarui!'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            \Log::error('Update permintaan error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    public function approve(Request $request)
    {
        $request->validate([
            'kode_permintaan' => 'required|exists:permintaan,kode_permintaan',
        ]);

        $permintaan = Permintaan::with(['detail.barang', 'pegawai.timKerja'])
            ->where('kode_permintaan', $request->kode_permintaan)
            ->firstOrFail();

        foreach ($permintaan->detail as $d) {
            if ($d->barang->stock < $d->jumlah) {
                return response()->json([
                    'message' => 'Stok barang tidak mencukupi.'
                ], 400);
            }

            if (!$d->barang || $d->barang->stock === null) {
                return response()->json([
                    'message' => 'Data barang tidak valid.'
                ], 422);
            }

            $d->barang->decrement('stock', $d->jumlah);
        }

        $permintaan->update([
            'status' => 'diterima'
        ]);

        // 📧 Kirim email & ambil statusnya
        $emailTerkirim = $this->kirimEmailJikaValid(
            $permintaan->pegawai->email ?? null,
            $permintaan
        );

        return response()->json([
            'message' => $emailTerkirim
                ? 'Permintaan berhasil disetujui dan email notifikasi telah dikirim ke pegawai.'
                : 'Permintaan berhasil disetujui, namun email pegawai tidak dikirim.'
        ]);
    }

    public function reject(Request $request)
    {
        $request->validate([
            'kode_permintaan' => 'required|exists:permintaan,kode_permintaan',
        ]);

        $permintaan = Permintaan::with(['detail.barang', 'pegawai'])
            ->where('kode_permintaan', $request->kode_permintaan)
            ->firstOrFail();

        $permintaan->update([
            'status' => 'ditolak'
        ]);

        // 📧 Kirim email & ambil statusnya
        $emailTerkirim = $this->kirimEmailJikaValid(
            $permintaan->pegawai->email ?? null,
            $permintaan
        );

        return response()->json([
            'message' => $emailTerkirim
                ? 'Permintaan berhasil ditolak dan email notifikasi telah dikirim ke pegawai.'
                : 'Permintaan berhasil ditolak, namun email pegawai tidak dikirim.'
        ]);
    }

    private function kirimEmailJikaValid($email, $permintaan): bool
    {
        // Email kosong
        if (empty($email)) {
            return false;
        }

        // Email tidak valid
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Kirim email
        Mail::to($email)->send(new StatusPermintaanMail($permintaan));

        return true;
    }

}
