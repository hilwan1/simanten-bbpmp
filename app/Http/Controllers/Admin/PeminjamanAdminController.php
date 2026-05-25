<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Kendaraan;
use App\Models\Supir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PeminjamanAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with([
            'pegawai',
            'detail.kendaraan',
            'detail.supir'
        ])
        ->where('status', 'pending')
        ->orderBy('start_date', 'desc');

        // Filter tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('start_date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Search (dibungkus agar tidak menabrak where status)
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('pegawai', function ($q2) use ($request) {
                    $q2->where('nama_lengkap', 'like', "%{$request->search}%");
                })
                ->orWhereHas('detail.kendaraan', function ($q2) use ($request) {
                    $q2->where('nama_kendaraan', 'like', "%{$request->search}%");
                });
            });
        }

        $peminjaman = $query->paginate(10);

        return view('admin.peminjaman_kendaraan', compact('peminjaman'));
    }

    public function approve(Request $request)
    {
        Peminjaman::where('id_peminjaman', $request->id_peminjaman)
            ->update(['status' => 'disetujui']);

        return back()->with('success', 'Peminjaman disetujui');
    }

    public function reject(Request $request)
    {
        Peminjaman::where('id_peminjaman', $request->id_peminjaman)
            ->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman ditolak');
    }

    public function riwayat(Request $request)
    {
        $query = Peminjaman::with([
            'pegawai',
            'detail.kendaraan',
            'detail.supir'
        ])->where('status', 'disetujui');

        // Filter tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('start_date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('pegawai', function ($q2) use ($request) {
                    $q2->where('nama_lengkap', 'like', '%' . $request->search . '%');
                })->orWhereHas('detail.kendaraan', function ($q2) use ($request) {
                    $q2->where('nama_kendaraan', 'like', '%' . $request->search . '%');
                });
            });
        }

        $peminjaman = $query->orderBy('start_date', 'desc')->paginate(10);

        return view('admin.riwayat_peminjaman_kendaraan', compact('peminjaman'));
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::with('detail.kendaraan', 'detail.supir')
            ->where('id_peminjaman', $id)
            ->firstOrFail();

        return response()->json([
            'peminjaman' => $peminjaman,
            'kendaraan'  => Kendaraan::all(),
            'supir'      => Supir::all(),
        ]);
    }

    public function update(Request $request)
    {
        // Debug data yang diterima
        \Log::info('Update peminjaman data:', $request->all());
        
        $validator = Validator::make($request->all(), [
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'detail'        => 'required|array|min:1',
            'detail.*.id_kendaraan' => 'required|exists:kendaraan,id_kendaraan',
            'detail.*.id_supir' => 'nullable|exists:supir,id_supir',
        ], [
            'detail.required' => 'Detail kendaraan harus diisi.',
            'detail.min' => 'Minimal 1 kendaraan harus dipilih.',
            'detail.*.id_kendaraan.required' => 'Kendaraan harus dipilih untuk setiap baris.',
            'detail.*.id_kendaraan.exists' => 'Kendaraan yang dipilih tidak valid.',
            'detail.*.id_supir.exists' => 'Supir yang dipilih tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        if ($validator->fails()) {
            \Log::error('Validation failed:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $peminjaman = Peminjaman::where('id_peminjaman', $request->id_peminjaman)->firstOrFail();

            // Cek apakah ada perubahan tanggal
            $tanggalBerubah = $peminjaman->start_date != $request->start_date || 
                             $peminjaman->end_date != $request->end_date;

            // update header
            $peminjaman->update([
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
            ]);

            // hapus detail lama
            $peminjaman->detail()->delete();

            // insert ulang
            foreach ($request->detail as $d) {
                $peminjaman->detail()->create([
                    'id_kendaraan' => $d['id_kendaraan'],
                    'id_supir'     => $d['id_supir'] ?? null,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman berhasil diperbarui',
                'tanggal_berubah' => $tanggalBerubah,
                'periode' => [
                    'start' => $request->start_date,
                    'end' => $request->end_date,
                    'formatted_start' => \Carbon\Carbon::parse($request->start_date)->format('d M Y'),
                    'formatted_end' => \Carbon\Carbon::parse($request->end_date)->format('d M Y'),
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
}