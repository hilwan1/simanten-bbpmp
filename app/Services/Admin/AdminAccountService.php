<?php

namespace App\Services\Admin;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminAccountService
{
    public function findById(int $adminId): Admin
    {
        return Admin::findOrFail($adminId);
    }

    public function getInitials(string $namaLengkap): string
    {
        $trimmed = trim($namaLengkap);
        if ($trimmed === '') {
            return 'AD';
        }

        $words = preg_split('/\s+/', $trimmed);
        if (count($words) >= 2) {
            return strtoupper(
                mb_substr($words[0], 0, 1, 'UTF-8') .
                mb_substr($words[1], 0, 1, 'UTF-8')
            );
        }

        return strtoupper(mb_substr($words[0], 0, 2, 'UTF-8'));
    }

    public function updateProfile(Admin $admin, array $data): Admin
    {
        $admin->update([
            'nama_lengkap' => $data['nama_lengkap'],
            'username' => $data['username'],
            'email' => $data['email'],
            'nip' => $data['nip'] ?? null,
        ]);

        return $admin->fresh();
    }

    public function changePassword(Admin $admin, string $currentPassword, string $newPassword): bool
    {
        if (!Hash::check($currentPassword, $admin->password)) {
            return false;
        }

        $admin->update([
            'password' => Hash::make($newPassword),
        ]);

        return true;
    }
}
