<?php

namespace App\Http\Controllers;

use App\Services\PeminjamanKendaraanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PeminjamanKendaraanController extends Controller
{
    public function __construct(
        private PeminjamanKendaraanService $peminjamanService,
    ) {
    }

    public function index(Request $request)
    {
        $timKerja = $this->peminjamanService->getTimKerja();
        $kendaraan = $this->peminjamanService->getAvailableVehicles(
            $request->input('tanggal_mulai'),
            $request->input('tanggal_selesai')
        );

        return view('peminjaman.kendaraan', compact('timKerja', 'kendaraan'));
    }

    public function getAvailableVehiclesByDate(Request $request)
    {
        try {
            $validated = $request->validate([
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            ]);

            $kendaraan = $this->peminjamanService->getAvailableVehicles(
                $validated['tanggal_mulai'],
                $validated['tanggal_selesai']
            );

            return response()->json([
                'success' => true,
                'kendaraan' => $kendaraan,
                'count' => count($kendaraan),
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('ERROR in getAvailableVehiclesByDate: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getPegawaiByTimKerja(Request $request)
    {
        try {
            return response()->json(
                $this->peminjamanService->getPegawaiByTimKerja($request->id_timker)
            );
        } catch (\Exception $e) {
            Log::error('ERROR in getPegawaiByTimKerja: ' . $e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'id_pegawai' => 'required|exists:pegawai,id_pegawai',
                'id_timker' => 'required|exists:timker,id_timker',
                'kendaraan_id' => 'required|array|min:1',
                'kendaraan_id.*' => 'exists:kendaraan,id_kendaraan',
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'keperluan' => 'required|string|max:500',
                'supir_kendaraan' => 'nullable|array',
                'supir_kendaraan.*' => 'nullable|exists:supir,id_supir',
            ]);

            $this->peminjamanService->createPeminjaman($validated);

            $jumlahKendaraan = count($validated['kendaraan_id']);

            return redirect()->route('peminjaman.kendaraan')
                ->with('success', "Permohonan peminjaman untuk $jumlahKendaraan kendaraan berhasil dikirim! Status akan segera diproses.");
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\RuntimeException $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        } catch (\Exception $e) {
            Log::error('ERROR in store peminjaman: ' . $e->getMessage());

            return redirect()->route('peminjaman.kendaraan')
                ->with('error', 'Gagal mengirim permohonan: ' . $e->getMessage());
        }
    }
}
