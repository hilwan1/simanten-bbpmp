<?php

namespace App\Http\Controllers;

use App\Services\PermintaanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PermintaanController extends Controller
{
    public function __construct(
        private PermintaanService $permintaanService,
    ) {
    }

    public function index(Request $request)
    {
        $selectedTimKerja = $request->session()->get('selected_timker');
        $selectedPegawai = $request->session()->get('selected_pegawai');

        $formData = $this->permintaanService->getInitialFormData($selectedTimKerja);

        return view('permintaan.permintaan', array_merge($formData, [
            'selectedTimKerja' => $selectedTimKerja,
            'selectedPegawai' => $selectedPegawai,
        ]));
    }

    public function getPegawaiByTimKerja($id_timker)
    {
        $pegawai = $this->permintaanService->getPjPegawaiByTimKerja($id_timker);

        return response()->json([
            'success' => true,
            'data' => $pegawai,
            'count' => $pegawai->count(),
        ]);
    }

    public function getPegawaiData($id_pegawai)
    {
        $data = $this->permintaanService->getPegawaiDetail($id_pegawai);

        if ($data === null) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function setSessionData(Request $request)
    {
        $request->validate([
            'id_timker' => 'required|exists:timker,id_timker',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
        ]);

        $request->session()->put('selected_timker', $request->id_timker);
        $request->session()->put('selected_pegawai', $request->id_pegawai);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
        ]);
    }

    public function getBarangByKategori($id_kategori)
    {
        return response()->json([
            'success' => true,
            'data' => $this->permintaanService->getBarangByKategori($id_kategori),
        ]);
    }

    public function searchBarang(Request $request)
    {
        $barang = $this->permintaanService->searchBarang(
            $request->input('kategori'),
            $request->input('search')
        );

        return response()->json([
            'success' => true,
            'data' => $barang,
        ]);
    }

    public function submitPermintaan(Request $request)
    {
        $validated = $request->validate([
            'tanggal_permintaan' => 'required|date',
            'barang' => 'required|array|min:1',
            'barang.*.kode' => 'required|string|exists:barang,kode_barang',
            'barang.*.jumlah' => 'required|integer|min:1',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
        ]);

        try {
            $result = $this->permintaanService->submitPermintaan($validated);
            $permintaan = $result['permintaan'];

            return response()->json([
                'success' => true,
                'message' => 'Permintaan berhasil disimpan!',
                'kode_display' => $result['kode_display'],
                'kode_permintaan' => $result['kode_permintaan'],
                'data' => [
                    'kode_display' => $result['kode_display'],
                    'kode_permintaan' => $result['kode_permintaan'],
                    'tanggal' => $permintaan->tanggal,
                    'total_barang' => $permintaan->total_barang,
                    'status' => $permintaan->status,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error submit permintaan: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function riwayatPermintaan(Request $request)
    {
        $idPegawai = $request->session()->get('selected_pegawai') ?? $request->input('id_pegawai');

        if (!$idPegawai) {
            $timKerja = $this->permintaanService->getTimKerjaList();

            return view('permintaan.riwayat-select', compact('timKerja'));
        }

        $result = $this->permintaanService->getRiwayatData(
            $idPegawai,
            $request->only(['filter_status', 'filter_tanggal_dari', 'filter_tanggal_sampai'])
        );
        $riwayat = $result['riwayat'];
        $pegawai = $result['pegawai'];

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $this->permintaanService->formatRiwayat($riwayat),
                'current_page' => $riwayat->currentPage(),
                'last_page' => $riwayat->lastPage(),
                'total' => $riwayat->total(),
                'per_page' => $riwayat->perPage(),
                'from' => $riwayat->firstItem(),
                'to' => $riwayat->lastItem(),
                'statistics' => $result['statistics'],
            ]);
        }

        return view('permintaan.riwayat', compact('riwayat', 'pegawai'));
    }

    public function daftarBarang(Request $request)
    {
        $result = $this->permintaanService->getDaftarBarangPaginated(
            $request->only(['kategori', 'status', 'search'])
        );
        $barang = $result['barang'];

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
                    'total' => $result['totalBarang'],
                    'tersedia' => $result['barangTersedia'],
                    'tidak_tersedia' => $result['barangTidakTersedia'],
                ],
            ]);
        }

        return view('barang.daftar', [
            'barang' => $barang,
            'kategori' => $result['kategori'],
            'totalBarang' => $result['totalBarang'],
            'barangTersedia' => $result['barangTersedia'],
            'barangTidakTersedia' => $result['barangTidakTersedia'],
        ]);
    }

    public function getDaftarBarang(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $this->permintaanService->getDaftarBarangList(
                $request->only(['kategori', 'search'])
            ),
        ]);
    }
}
