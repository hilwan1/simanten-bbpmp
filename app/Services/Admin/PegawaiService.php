<?php

namespace App\Services\Admin;

use App\Models\Pegawai;
use App\Models\TimKerja;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PegawaiService
{
    public function paginate(?string $search, int $perPage = 10): LengthAwarePaginator
    {
        $query = Pegawai::with(['timKerja', 'roles'])
            ->orderBy('nama_lengkap');

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    public function getTimKerja(): Collection
    {
        return TimKerja::all();
    }

    public function findWithRelations(int|string $id): Pegawai
    {
        return Pegawai::with(['timKerja', 'roles'])->findOrFail($id);
    }

    /**
     * Normalize role IDs sent as a JSON-encoded string or raw array.
     */
    public function decodeRoleIds(mixed $rawRoles): array
    {
        if (empty($rawRoles)) {
            return [];
        }

        $decoded = is_string($rawRoles) ? json_decode($rawRoles, true) : $rawRoles;
        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_filter($decoded, static fn ($id) => $id !== null && $id !== ''));
    }

    public function create(array $data, array $roleIds = []): Pegawai
    {
        return DB::transaction(function () use ($data, $roleIds) {
            $pegawai = Pegawai::create([
                'nama_lengkap' => $data['nama_lengkap'],
                'nip' => $data['nip'],
                'email' => $data['email'] ?? null,
                'no_hp' => $data['no_hp'] ?? null,
                'id_timker' => $data['id_timker'],
            ]);

            if ($roleIds !== []) {
                $pegawai->roles()->attach($roleIds);
            }

            return $pegawai->load('roles', 'timKerja');
        });
    }

    public function update(int|string $id, array $data, array $roleIds = []): Pegawai
    {
        $pegawai = Pegawai::findOrFail($id);

        return DB::transaction(function () use ($pegawai, $data, $roleIds) {
            $pegawai->update([
                'nama_lengkap' => $data['nama_lengkap'],
                'nip' => $data['nip'],
                'email' => $data['email'] ?? null,
                'no_hp' => $data['no_hp'] ?? null,
                'id_timker' => $data['id_timker'],
            ]);

            $pegawai->roles()->sync($roleIds);

            return $pegawai->load('roles', 'timKerja');
        });
    }

    public function delete(int|string $id): void
    {
        DB::transaction(function () use ($id) {
            $pegawai = Pegawai::findOrFail($id);
            $pegawai->roles()->detach();
            $pegawai->delete();
        });
    }

    public function isNipTaken(string $nip, int|string|null $excludeId = null): bool
    {
        $query = Pegawai::where('nip', $nip);

        if ($excludeId !== null && $excludeId !== '') {
            $query->where('id_pegawai', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function isEmailTaken(?string $email, int|string|null $excludeId = null): bool
    {
        if (empty($email)) {
            return false;
        }

        $query = Pegawai::where('email', $email);

        if ($excludeId !== null && $excludeId !== '') {
            $query->where('id_pegawai', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function datatable(?string $search, int $length = 10, int $draw = 1): array
    {
        $pegawai = $this->paginate($search, $length);

        return [
            'draw' => $draw,
            'recordsTotal' => Pegawai::count(),
            'recordsFiltered' => $pegawai->total(),
            'data' => $pegawai->items(),
        ];
    }

    public function assignRole(int|string $pegawaiId, int|string $roleId): ?Pegawai
    {
        return DB::transaction(function () use ($pegawaiId, $roleId) {
            $pegawai = Pegawai::findOrFail($pegawaiId);

            // Qualify pivot column to avoid ambiguous id_role in join.
            if ($pegawai->roles()->where('pegawai_role.id_role', $roleId)->exists()) {
                return null;
            }

            $pegawai->roles()->attach($roleId);

            return $pegawai->load('roles');
        });
    }

    public function removeRole(int|string $pegawaiId, int|string $roleId): void
    {
        DB::transaction(function () use ($pegawaiId, $roleId) {
            $pegawai = Pegawai::findOrFail($pegawaiId);
            $pegawai->roles()->detach($roleId);
        });
    }
}
