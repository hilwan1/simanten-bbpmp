<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Role;
use App\Models\TimKerja;
use Illuminate\Support\Facades\DB;

class RoleManagementController extends Controller
{
    /**
     * Menampilkan halaman manajemen role
     */
    public function index()
    {
        // Ambil semua pegawai dengan role mereka
        $pegawai = Pegawai::with('roles')->get();
        $roles = Role::all();
        
        // Hitung jumlah pegawai per role
        $roleStats = [];
        foreach ($roles as $role) {
            $roleStats[$role->id_role] = [
                'nama_role' => $role->nama_role,
                'jumlah' => $role->pegawai()->count()
            ];
        }
        
        return view('admin.pegawai.roles', compact('pegawai', 'roles', 'roleStats'));
    }

    /**
     * Assign role ke pegawai
     */
    public function assignRole(Request $request)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_role' => 'required|exists:role,id_role'
        ]);

        DB::beginTransaction();
        try {
            $pegawai = Pegawai::find($validated['id_pegawai']);
            
            // Cek apakah role sudah ada
            if ($pegawai->roles()->where('id_role', $validated['id_role'])->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role sudah ada pada pegawai ini'
                ], 400);
            }
            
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
    public function removeRole(Request $request)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_role' => 'required|exists:role,id_role'
        ]);

        DB::beginTransaction();
        try {
            $pegawai = Pegawai::find($validated['id_pegawai']);
            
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