<?php

namespace App\Services;

use App\Models\Kendaraan;
use App\Models\Pegawai;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\TimKerja;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PeminjamanKendaraanService
{
    private const VEHICLE_IMAGES = [
        'Sedan' => 'images/kendaraan/sedan.png',
        'Micro Bus' => 'images/kendaraan/micro-bus.png',
        'Minibus' => 'images/kendaraan/minibus.png',
        'Pickup' => 'images/kendaraan/pickup.png',
        'Sepeda Motor' => 'images/kendaraan/sepeda-motor.png',
        'Kendaraan Bermotor Beroda Dua Lainnya' => 'images/kendaraan/motor.png',
        'Mobil Work Shop/Services' => 'images/kendaraan/truck.png',
    ];

    public function getTimKerja(): Collection
    {
        return TimKerja::orderBy('nama_timker')->get();
    }

    public function getPegawaiByTimKerja(int|string $timkerId): Collection
    {
        return Pegawai::where('id_timker', $timkerId)
            ->orderBy('nama_lengkap')
            ->get(['id_pegawai', 'nama_lengkap', 'nip']);
    }

    public function getAvailableVehicles(?string $tanggalMulai = null, ?string $tanggalSelesai = null): array
    {
        try {
            $query = Kendaraan::with('jenis');

            if ($tanggalMulai && $tanggalSelesai) {
                $startDate = Carbon::parse($tanggalMulai)->format('Y-m-d');
                $endDate = Carbon::parse($tanggalSelesai)->format('Y-m-d');

                $bookedVehicleIds = PeminjamanDetail::join('peminjaman', 'peminjaman_detail.id_peminjaman', '=', 'peminjaman.id_peminjaman')
                    ->where('peminjaman.start_date', '<=', $endDate)
                    ->where('peminjaman.end_date', '>=', $startDate)
                    ->whereIn('peminjaman.status', ['disetujui', 'pending'])
                    ->pluck('peminjaman_detail.id_kendaraan')
                    ->unique()
                    ->all();

                if ($bookedVehicleIds !== []) {
                    $query->whereNotIn('id_kendaraan', $bookedVehicleIds);
                }
            } else {
                $query->where('status', 'tersedia');
            }

            return $query->orderBy('id_jenis')
                ->get()
                ->map(function (Kendaraan $item) {
                    $jenisNama = $item->jenis->nama_jenis ?? 'Tidak Diketahui';

                    return [
                        'id' => $item->id_kendaraan,
                        'nama' => $item->nama_kendaraan . ' - ' . $item->plat_nomor,
                        'jenis' => $jenisNama,
                        'gambar' => $this->getVehicleImage($jenisNama),
                        'nama_kendaraan' => $item->nama_kendaraan,
                        'plat_nomor' => $item->plat_nomor,
                        'status' => 'tersedia',
                    ];
                })
                ->all();
        } catch (\Exception $e) {
            Log::error('Error in getAvailableVehicles: ' . $e->getMessage());

            return [];
        }
    }

    public function isVehicleAvailableForPeriod(int|string $vehicleId, string $startDate, string $endDate): bool
    {
        try {
            if (!Kendaraan::find($vehicleId)) {
                return false;
            }

            return !PeminjamanDetail::join('peminjaman', 'peminjaman_detail.id_peminjaman', '=', 'peminjaman.id_peminjaman')
                ->where('peminjaman_detail.id_kendaraan', $vehicleId)
                ->where('peminjaman.start_date', '<=', $endDate)
                ->where('peminjaman.end_date', '>=', $startDate)
                ->whereIn('peminjaman.status', ['disetujui', 'pending'])
                ->exists();
        } catch (\Exception $e) {
            Log::error('Error in isVehicleAvailableForPeriod: ' . $e->getMessage());

            return false;
        }
    }

    public function createPeminjaman(array $validated): Peminjaman
    {
        $kendaraanIds = $validated['kendaraan_id'];
        $startDate = $validated['tanggal_mulai'];
        $endDate = $validated['tanggal_selesai'];

        foreach ($kendaraanIds as $kendaraanId) {
            if (!$this->isVehicleAvailableForPeriod($kendaraanId, $startDate, $endDate)) {
                $kendaraan = Kendaraan::find($kendaraanId);
                $vehicleName = $kendaraan
                    ? $kendaraan->nama_kendaraan . ' (' . $kendaraan->plat_nomor . ')'
                    : 'Kendaraan ID ' . $kendaraanId;

                throw new \RuntimeException(
                    'Kendaraan ' . $vehicleName . ' sudah tidak tersedia pada periode tersebut. Silakan refresh halaman dan pilih kendaraan lain.'
                );
            }
        }

        return DB::transaction(function () use ($validated, $kendaraanIds, $startDate, $endDate) {
            $idPeminjaman = 'PMJ-' . date('Ymd') . '-' . str_pad((string) mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

            $peminjaman = Peminjaman::create([
                'id_peminjaman' => $idPeminjaman,
                'id_pegawai' => $validated['id_pegawai'],
                'start_date' => $startDate,
                'end_date' => $endDate,
                'keperluan' => $validated['keperluan'],
                'status' => 'pending',
            ]);

            $supirKendaraan = $validated['supir_kendaraan'] ?? [];

            foreach ($kendaraanIds as $kendaraanId) {
                PeminjamanDetail::create([
                    'id_peminjaman' => $idPeminjaman,
                    'id_kendaraan' => $kendaraanId,
                    'id_supir' => $supirKendaraan[$kendaraanId] ?? null,
                ]);

                Kendaraan::where('id_kendaraan', $kendaraanId)
                    ->update(['status' => 'dipinjam']);
            }

            return $peminjaman;
        });
    }

    public function getVehicleImage(string $jenis): string
    {
        return self::VEHICLE_IMAGES[$jenis] ?? 'images/kendaraan/default-vehicle.png';
    }
}
