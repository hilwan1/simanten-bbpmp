<?php

namespace App\Services\Admin;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RoleService
{
    public function allWithPegawaiCount(): Collection
    {
        return Role::withCount('pegawai')->get();
    }

    public function options(): Collection
    {
        return Role::orderBy('nama_role')->get();
    }

    public function findOrFail(int|string $id): Role
    {
        return Role::findOrFail($id);
    }

    public function create(string $namaRole): Role
    {
        return DB::transaction(fn () => Role::create([
            'nama_role' => $namaRole,
        ]));
    }

    public function update(int|string $id, string $namaRole): Role
    {
        $role = Role::findOrFail($id);

        return DB::transaction(function () use ($role, $namaRole) {
            $role->update(['nama_role' => $namaRole]);

            return $role;
        });
    }

    public function delete(int|string $id): void
    {
        DB::transaction(function () use ($id) {
            $role = Role::findOrFail($id);
            $role->pegawai()->detach();
            $role->delete();
        });
    }

    public function isNameTaken(string $namaRole, int|string|null $excludeId = null): bool
    {
        $query = Role::where('nama_role', $namaRole);

        if ($excludeId !== null && $excludeId !== '') {
            $query->where('id_role', '!=', $excludeId);
        }

        return $query->exists();
    }
}
