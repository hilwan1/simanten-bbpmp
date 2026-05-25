<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permintaan;
use Carbon\Carbon;
use App\Exports\RekapTimKerjaExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelExcel;
use Barryvdh\DomPDF\Facade\Pdf;



class RekapController extends Controller
{
    public function index()
    {
        return view('admin.rekap');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date'
        ]);

        $awal = Carbon::parse($request->tanggal_awal)->startOfDay();
        $akhir = Carbon::parse($request->tanggal_akhir)->endOfDay();

        $data = Permintaan::with(['pegawai'])
            ->whereBetween('tanggal', [$awal, $akhir])
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('admin.rekap', [
            'data' => $data,
            'tanggal_awal' => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir
        ]);
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
        new RekapTimKerjaExport(
            $request->tanggal_awal,
            $request->tanggal_akhir
        ),
        'rekap-permintaan-tim-kerja.xlsx'
    );
    }

    public function exportPdf(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $data = Permintaan::with(['pegawai.timKerja', 'detail.barang'])
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->whereIn('status', ['diinput', 'diterima'])
            ->get()
            ->groupBy(function ($p) {
                return optional(
                    optional($p->pegawai)->timKerja
                )->nama_timker ?? '-';
            });

        $pdf = PDF::loadView('admin.rekap_pdf', [
            'data' => $data,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir
        ])
        ->setPaper('a4', 'portrait');

        return $pdf->stream('rekap-tim-kerja.pdf');
    }
}
