<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Role;
use App\Services\Admin\PegawaiService;
use App\Services\Admin\RoleService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiAdminController extends Controller
{
    public function __construct(
        private PegawaiService $pegawaiService,
        private RoleService $roleService,
    ) {
    }

    public function index(Request $request)
    {
        $pegawai = $this->pegawaiService->paginate($request->input('search'));
        $roles = $this->roleService->allWithPegawaiCount();
        $timkerja = $this->pegawaiService->getTimKerja();

        return view('admin.pegawai.index', compact('pegawai', 'roles', 'timkerja'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'nip' => 'required|string|size:18|unique:pegawai,nip',
            'email' => 'nullable|email|max:150|unique:pegawai,email',
            'no_hp' => 'nullable|string|max:20',
            'id_timker' => 'required|exists:timker,id_timker',
            'roles' => 'nullable|string',
        ]);

        try {
            $roleIds = $this->pegawaiService->decodeRoleIds($validated['roles'] ?? null);
            $pegawai = $this->pegawaiService->create($validated, $roleIds);

            return response()->json([
                'success' => true,
                'message' => 'Pegawai berhasil ditambahkan',
                'data' => $pegawai,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan pegawai: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $pegawai = $this->pegawaiService->findWithRelations($id);

        return response()->json([
            'success' => true,
            'data' => $pegawai,
        ]);
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'nip' => [
                'required',
                'string',
                'size:18',
                Rule::unique('pegawai', 'nip')->ignore($pegawai->id_pegawai, 'id_pegawai'),
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('pegawai', 'email')->ignore($pegawai->id_pegawai, 'id_pegawai'),
            ],
            'no_hp' => 'nullable|string|max:20',
            'id_timker' => 'required|exists:timker,id_timker',
            'roles' => 'nullable|string',
        ]);

        try {
            $roleIds = $this->pegawaiService->decodeRoleIds($validated['roles'] ?? null);
            $updated = $this->pegawaiService->update($id, $validated, $roleIds);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil diupdate',
                'data' => $updated,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate pegawai: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->pegawaiService->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Pegawai berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pegawai: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function checkNip(Request $request)
    {
        $exists = $this->pegawaiService->isNipTaken((string) $request->nip, $request->id);

        return response()->json([
            'exists' => $exists,
            'available' => !$exists,
        ]);
    }

    public function checkEmail(Request $request)
    {
        $exists = $this->pegawaiService->isEmailTaken($request->email, $request->id);

        return response()->json([
            'exists' => $exists,
            'available' => !$exists,
        ]);
    }

    public function getData(Request $request)
    {
        $search = $request->input('search.value');
        $length = (int) ($request->input('length') ?? 10);
        $draw = (int) ($request->input('draw') ?? 1);

        return response()->json(
            $this->pegawaiService->datatable($search, $length, $draw)
        );
    }

    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'nama_role' => 'required|string|max:50|unique:role,nama_role',
        ]);

        try {
            $role = $this->roleService->create($validated['nama_role']);

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil ditambahkan',
                'data' => $role,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan role: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function updateRole(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'nama_role' => [
                'required',
                'string',
                'max:50',
                Rule::unique('role', 'nama_role')->ignore($role->id_role, 'id_role'),
            ],
        ]);

        try {
            $updated = $this->roleService->update($id, $validated['nama_role']);

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil diupdate',
                'data' => $updated,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate role: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroyRole($id)
    {
        try {
            $this->roleService->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus role: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function checkRoleName(Request $request)
    {
        $exists = $this->roleService->isNameTaken((string) $request->nama_role, $request->id);

        return response()->json([
            'exists' => $exists,
            'available' => !$exists,
        ]);
    }

    public function getRoleOptions()
    {
        return response()->json([
            'success' => true,
            'data' => $this->roleService->options(),
        ]);
    }

    public function assignRoleToPegawai(Request $request, $id)
    {
        $validated = $request->validate([
            'id_role' => 'required|exists:role,id_role',
        ]);

        try {
            $pegawai = $this->pegawaiService->assignRole($id, $validated['id_role']);

            if ($pegawai === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role sudah ada pada pegawai ini',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil ditambahkan ke pegawai',
                'data' => $pegawai,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan role: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function removeRoleFromPegawai(Request $request, $id)
    {
        $validated = $request->validate([
            'id_role' => 'required|exists:role,id_role',
        ]);

        try {
            $this->pegawaiService->removeRole($id, $validated['id_role']);

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil dihapus dari pegawai',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus role: ' . $e->getMessage(),
            ], 500);
        }
    }
}
