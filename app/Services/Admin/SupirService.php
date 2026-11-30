<?php

namespace App\Services\Admin;

use App\Models\Supir;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class SupirService
{
    public function paginate(?string $search, int $perPage = 10): LengthAwarePaginator
    {
        $query = Supir::query();

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_supir', 'like', "%{$search}%")
                    ->orWhere('id_supir', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('nama_supir')->paginate($perPage);
    }

    public function create(array $data): Supir
    {
        return Supir::create([
            'id_supir' => $data['id_supir'],
            'nama_supir' => $data['nama_supir'],
        ]);
    }

    public function findOrFail(string $id): Supir
    {
        return Supir::findOrFail($id);
    }

    public function update(string $id, array $data): Supir
    {
        $supir = Supir::findOrFail($id);
        $supir->update($data);

        return $supir;
    }

    public function delete(string $id): string
    {
        $supir = Supir::findOrFail($id);
        $nama = $supir->nama_supir;
        $supir->delete();

        return $nama;
    }

    public function list(?string $search, int $limit = 20): Collection
    {
        $query = Supir::query();

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_supir', 'like', "%{$search}%")
                    ->orWhere('id_supir', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('nama_supir')->limit($limit)->get();
    }

    public function isIdTaken(string $idSupir): bool
    {
        return Supir::where('id_supir', $idSupir)->exists();
    }
}
