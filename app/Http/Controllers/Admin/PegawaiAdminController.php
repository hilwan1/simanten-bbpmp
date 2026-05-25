<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Role;
use App\Models\TimKerja;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PegawaiAdminController extends Controller
{
    /**
     * Menampilkan daftar pegawai
     */
   public function index(Request $request)
{
    $query = Pegawai::with(['timKerja', 'roles'])
        ->orderBy('nama_lengkap');

    // Filter pencarian
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama_lengkap', 'like', "%{$search}%")
              ->orWhere('nip', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $pegawai = $query->paginate(10);
    $roles = Role::all();
    $timkerja = TimKerja::all();
    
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
        'roles' => 'nullable|string'
    ]);

    DB::beginTransaction();
    try {
        // Buat pegawai TANPA password
        $pegawai = Pegawai::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'nip' => $validated['nip'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'id_timker' => $validated['id_timker'],
        ]);

        $roles = [];
        if (!empty($validated['roles'])) {
            if (is_string($validated['roles'])) {
                $roles = json_decode($validated['roles'], true);
            }
            if (!is_array($roles)) {
                $roles = [];
            }
        }
        
        if (!empty($roles)) {
            $pegawai->roles()->attach($roles);
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Pegawai berhasil ditambahkan',
            'data' => $pegawai->load('roles', 'timKerja')
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal menambahkan pegawai: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Menampilkan detail pegawai
     */
    public function show($id)
    {
        $pegawai = Pegawai::with(['timKerja', 'roles'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $pegawai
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
            Rule::unique('pegawai', 'nip')->ignore($pegawai->id_pegawai, 'id_pegawai')
        ],
        'email' => [
            'nullable',
            'email',
            'max:150',
            Rule::unique('pegawai', 'email')->ignore($pegawai->id_pegawai, 'id_pegawai')
        ],
        'no_hp' => 'nullable|string|max:20',
        'id_timker' => 'required|exists:timker,id_timker',
        'roles' => 'nullable|string'
    ]);

    DB::beginTransaction();
    try {
        // Update data pegawai TANPA password
        $updateData = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'nip' => $validated['nip'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'id_timker' => $validated['id_timker'],
        ];

        $pegawai->update($updateData);

        $roles = [];
        if (!empty($validated['roles'])) {
            if (is_string($validated['roles'])) {
                $roles = json_decode($validated['roles'], true);
            }
            if (!is_array($roles)) {
                $roles = [];
            }
        }
        
        $pegawai->roles()->sync($roles);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Data pegawai berhasil diupdate',
            'data' => $pegawai->load('roles', 'timKerja')
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupdate pegawai: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Menghapus pegawai
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $pegawai = Pegawai::findOrFail($id);
            
            // Hapus relasi roles terlebih dahulu
            $pegawai->roles()->detach();
            
            // Hapus pegawai
            $pegawai->delete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Pegawai berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pegawai: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cek NIP unik
     */
    public function checkNip(Request $request)
    {
        $nip = $request->nip;
        $id = $request->id;
        
        $query = Pegawai::where('nip', $nip);
        
        if ($id) {
            $query->where('id_pegawai', '!=', $id);
        }
        
        $exists = $query->exists();
        
        return response()->json([
            'exists' => $exists,
            'available' => !$exists
        ]);
    }

    /**
     * Cek email unik
     */
    public function checkEmail(Request $request)
    {
        $email = $request->email;
        $id = $request->id;
        
        if (empty($email)) {
            return response()->json([
                'exists' => false,
                'available' => true
            ]);
        }
        
        $query = Pegawai::where('email', $email);
        
        if ($id) {
            $query->where('id_pegawai', '!=', $id);
        }
        
        $exists = $query->exists();
        
        return response()->json([
            'exists' => $exists,
            'available' => !$exists
        ]);
    }

    /**
     * Get data untuk datatable
     */
    public function getData(Request $request)
    {
        $query = Pegawai::with(['timKerja', 'roles'])
            ->orderBy('nama_lengkap');

        // Filter pencarian
        if ($request->has('search') && $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                  ->orWhere('nip', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        $pegawai = $query->paginate($request->length ?? 10);
        
        return response()->json([
            'draw' => $request->draw ?? 1,
            'recordsTotal' => Pegawai::count(),
            'recordsFiltered' => $pegawai->total(),
            'data' => $pegawai->items()
        ]);
    }

    /**
     * Menyimpan role baru
     */
    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'nama_role' => 'required|string|max:50|unique:role,nama_role'
        ]);

        DB::beginTransaction();
        try {
            $role = Role::create([
                'nama_role' => $validated['nama_role']
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil ditambahkan',
                'data' => $role
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan role: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengupdate role
     */
    public function updateRole(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'nama_role' => [
                'required',
                'string',
                'max:50',
                Rule::unique('role', 'nama_role')->ignore($role->id_role, 'id_role')
            ]
        ]);

        DB::beginTransaction();
        try {
            $role->update([
                'nama_role' => $validated['nama_role']
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil diupdate',
                'data' => $role
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate role: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus role
     */
    public function destroyRole($id)
    {
        DB::beginTransaction();
        try {
            $role = Role::findOrFail($id);
            
            // Hapus relasi dengan pegawai terlebih dahulu
            $role->pegawai()->detach();
            
            // Hapus role
            $role->delete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Role berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus role: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cek nama role unik
     */
    public function checkRoleName(Request $request)
    {
        $nama_role = $request->nama_role;
        $id = $request->id;
        
        $query = Role::where('nama_role', $nama_role);
        
        if ($id) {
            $query->where('id_role', '!=', $id);
        }
        
        $exists = $query->exists();
        
        return response()->json([
            'exists' => $exists,
            'available' => !$exists
        ]);
    }

    /**
     * Get semua role untuk select options
     */
    public function getRoleOptions()
    {
        $roles = Role::orderBy('nama_role')->get();
        
        return response()->json([
            'success' => true,
            'data' => $roles
        ]);
    }

    /**
 * Assign role ke pegawai
 */
public function assignRoleToPegawai(Request $request, $id)
{
    $validated = $request->validate([
        'id_role' => 'required|exists:role,id_role'
    ]);

    DB::beginTransaction();
    try {
        $pegawai = Pegawai::findOrFail($id);
        
        // PERBAIKAN: Gunakan wherePivot untuk menghindari ambiguity
        // Cara 1: Query yang lebih spesifik
        if ($pegawai->roles()->where('pegawai_role.id_role', $validated['id_role'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Role sudah ada pada pegawai ini'
            ], 400);
        }
        
        // Cara alternatif: Cek melalui pivot table langsung
        // if (DB::table('pegawai_role')
        //     ->where('id_pegawai', $id)
        //     ->where('id_role', $validated['id_role'])
        //     ->exists()) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Role sudah ada pada pegawai ini'
        //     ], 400);
        // }
        
        // Attach role
        $pegawai->roles()->attach($validated['id_role']);
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Role berhasil ditambahkan ke pegawai',
            'data' => $pegawai->load('roles')
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal menambahkan role: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Remove role dari pegawai
 */
public function removeRoleFromPegawai(Request $request, $id)
{
    $validated = $request->validate([
        'id_role' => 'required|exists:role,id_role'
    ]);

    DB::beginTransaction();
    try {
        $pegawai = Pegawai::findOrFail($id);
        
        // Detach role
        $pegawai->roles()->detach($validated['id_role']);
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Role berhasil dihapus dari pegawai'
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus role: ' . $e->getMessage()
        ], 500);
    }
}

}