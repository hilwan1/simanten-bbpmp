<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminAccountService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminAccountController extends Controller
{
    public function __construct(
        private AdminAccountService $accountService,
    ) {
    }

    public function index(Request $request)
    {
        $admin = $this->accountService->findById($this->resolveAdminId($request));
        $initials = $this->accountService->getInitials((string) $admin->nama_lengkap);

        return view('admin.akun', compact('admin', 'initials'));
    }

    public function updateProfile(Request $request)
    {
        $admin = $this->accountService->findById($this->resolveAdminId($request));

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('admins', 'username')->ignore($admin->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],
            'nip' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('admins', 'nip')->ignore($admin->id),
            ],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'nip.unique' => 'NIP sudah terdaftar.',
        ]);

        $updated = $this->accountService->updateProfile($admin, $validated);

        $request->session()->put([
            'user_name' => $updated->nama_lengkap,
            'user_email' => $updated->email,
            'user_nip' => $updated->nip,
        ]);

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Informasi akun admin berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $admin = $this->accountService->findById($this->resolveAdminId($request));

        $validated = $request->validateWithBag('passwordUpdate', [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed|different:current_password',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'new_password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        $changed = $this->accountService->changePassword(
            $admin,
            $validated['current_password'],
            $validated['new_password']
        );

        if (!$changed) {
            return redirect()
                ->route('admin.akun.index')
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.'], 'passwordUpdate');
        }

        return redirect()
            ->route('admin.akun.index')
            ->with('success_password', 'Password admin berhasil diperbarui.');
    }

    private function resolveAdminId(Request $request): int
    {
        return (int) ($request->session()->get('admin_id') ?? $request->session()->get('user_id'));
    }
}
