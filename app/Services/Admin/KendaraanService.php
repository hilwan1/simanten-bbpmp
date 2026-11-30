<?php

namespace App\Services\Admin;

use App\Models\JenisKendaraan;
use App\Models\Kendaraan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class KendaraanService
{
    /**
     * Paginate kendaraan with optional search and jenis filter.
     */
    public function paginate(?string $search, ?string $jenisId, int $perPage = 10): LengthAwarePaginator
    {
        $query = Kendaraan::with('jenis');

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kendaraan', 'like', "%{$search}%")
                    ->orWhere('plat_nomor', 'like', "%{$search}%");
            });
        }

        if ($jenisId !== null && $jenisId !== '') {
            $query->where('id_jenis', $jenisId);
        }

        return $query->orderBy('nama_kendaraan')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getJenisList(): Collection
    {
        return JenisKendaraan::orderBy('nama_jenis')->get();
    }

    public function create(array $data): Kendaraan
    {
        return Kendaraan::create([
            'nama_kendaraan' => $data['nama_kendaraan'],
            'plat_nomor' => $data['plat_nomor'],
            'id_jenis' => $data['id_jenis'],
            'status' => $data['status'],
        ]);
    }

    public function findWithJenis(int|string $id): Kendaraan
    {
        return Kendaraan::with('jenis')->findOrFail($id);
    }

    public function update(int|string $id, array $data): Kendaraan
    {
        $kendaraan = Kendaraan::findOrFail($id);
        $kendaraan->update($data);

        return $kendaraan->load('jenis');
    }

    public function delete(int|string $id): string
    {
        $kendaraan = Kendaraan::findOrFail($id);
        $nama = $kendaraan->nama_kendaraan;
        $kendaraan->delete();

        return $nama;
    }

    public function list(?string $search, bool $aktifOnly = false, int $limit = 20): Collection
    {
        $query = Kendaraan::with('jenis');

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kendaraan', 'like', "%{$search}%")
                    ->orWhere('plat_nomor', 'like', "%{$search}%");
            });
        }

        if ($aktifOnly) {
            $query->where('status', true);
        }

        return $query->orderBy('nama_kendaraan')->limit($limit)->get();
    }

    public function isPlatNomorTaken(string $platNomor, int|string|null $excludeId = null): bool
    {
        $query = Kendaraan::where('plat_nomor', $platNomor);

        if ($excludeId !== null && $excludeId !== '') {
            $query->where('id_kendaraan', '!=', $excludeId);
        }

        return $query->exists();
    }
}
