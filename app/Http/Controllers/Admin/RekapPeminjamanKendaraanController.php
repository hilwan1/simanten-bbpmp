<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapPeminjamanKendaraanController extends Controller
{
    public function index()
    {
        return view('admin.rekap_peminjaman');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'tanggal_awal'  => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $tanggal_awal  = $request->tanggal_awal;
        $tanggal_akhir = $request->tanggal_akhir;

        $data = Peminjaman::with([
                'pegawai',
                'detail.kendaraan',
                'detail.supir'
            ])
            ->whereBetween('start_date', [
                Carbon::parse($tanggal_awal)->startOfDay(),
                Carbon::parse($tanggal_akhir)->endOfDay()
            ])
            ->orderBy('start_date', 'asc')
            ->get();

        // Ubah ini untuk menggunakan view yang sama
        return view('admin.rekap_peminjaman', compact(
            'data',
            'tanggal_awal',
            'tanggal_akhir'
        ));
    }
}
