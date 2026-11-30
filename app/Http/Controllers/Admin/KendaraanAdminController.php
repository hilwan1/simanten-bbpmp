<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\KendaraanService;
use App\Services\Admin\SupirService;
use Illuminate\Http\Request;

class KendaraanAdminController extends Controller
{
    public function __construct(
        private KendaraanService $kendaraanService,
        private SupirService $supirService,
    ) {
    }

    public function index(Request $request)
    {
        $viewMode = $request->get('view', 'kendaraan');
        $jenisKendaraan = $this->kendaraanService->getJenisList();
        $search = $request->input('search');

        if ($viewMode === 'supir') {
            $supir = $this->supirService->paginate($search);

            return view('admin.datakendaraan', compact('supir', 'jenisKendaraan', 'viewMode'));
        }

        $kendaraan = $this->kendaraanService->paginate($search, $request->input('jenis'));

        return view('admin.datakendaraan', compact('kendaraan', 'jenisKendaraan', 'viewMode'));
    }

    public function store(Request $request)
    {
        $isSupir = $request->input('type') === 'supir';

        if ($isSupir) {
            $validated = $request->validate([
                'id_supir' => 'required|string|max:20|unique:supir,id_supir',
                'nama_supir' => 'required|string|max:100',
            ]);

            try {
                $this->supirService->create($validated);

                return $this->respondSuccess($request, 'Supir berhasil ditambahkan', 'admin.kendaraan.index', ['view' => 'supir']);
            } catch (\Exception $e) {
                return $this->respondError($request, 'Gagal menambahkan supir: ' . $e->getMessage());
            }
        }

        $validated = $request->validate([
            'nama_kendaraan' => 'required|string|max:100',
            'plat_nomor' => 'required|string|max:20|unique:kendaraan,plat_nomor',
            'id_jenis' => 'required|exists:jenis_kendaraan,id_jenis',
            'status' => 'required|boolean',
        ]);

        try {
            $this->kendaraanService->create($validated);

            return $this->respondSuccess($request, 'Kendaraan berhasil ditambahkan', 'admin.kendaraan.index');
        } catch (\Exception $e) {
            return $this->respondError($request, 'Gagal menambahkan kendaraan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            if (request()->input('type') === 'supir') {
                $supir = $this->supirService->findOrFail((string) $id);

                return response()->json([
                    'success' => true,
                    'data' => [
                        'id_supir' => $supir->id_supir,
                        'nama_supir' => $supir->nama_supir,
                    ],
                ]);
            }

            $kendaraan = $this->kendaraanService->findWithJenis($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id_kendaraan' => $kendaraan->id_kendaraan,
                    'nama_kendaraan' => $kendaraan->nama_kendaraan,
                    'plat_nomor' => $kendaraan->plat_nomor,
                    'id_jenis' => $kendaraan->id_jenis,
                    'status' => $kendaraan->status,
                    'nama_jenis' => $kendaraan->jenis->nama_jenis ?? null,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage(),
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if ($request->input('type') === 'supir') {
                $validated = $request->validate([
                    'id_supir' => 'required|string|max:20|unique:supir,id_supir,' . $id . ',id_supir',
                    'nama_supir' => 'required|string|max:100',
                ]);

                $this->supirService->update((string) $id, $validated);

                return $this->respondSuccess($request, 'Data supir berhasil diperbarui', 'admin.kendaraan.index', ['view' => 'supir']);
            }

            $validated = $request->validate([
                'nama_kendaraan' => 'required|string|max:100',
                'plat_nomor' => 'required|string|max:20|unique:kendaraan,plat_nomor,' . $id . ',id_kendaraan',
                'id_jenis' => 'required|exists:jenis_kendaraan,id_jenis',
                'status' => 'required|boolean',
            ]);

            $kendaraan = $this->kendaraanService->update($id, $validated);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data kendaraan berhasil diperbarui',
                    'data' => $kendaraan,
                ]);
            }

            return redirect()
                ->route('admin.kendaraan.index')
                ->with('success', 'Data kendaraan berhasil diperbarui');
        } catch (\Exception $e) {
            return $this->respondError($request, 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $request = request();
        $isSupir = $request->input('type') === 'supir';

        try {
            if ($isSupir) {
                $namaSupir = $this->supirService->delete((string) $id);

                return $this->respondSuccess($request, "Supir '{$namaSupir}' berhasil dihapus", 'admin.kendaraan.index', ['view' => 'supir']);
            }

            $namaKendaraan = $this->kendaraanService->delete($id);

            return $this->respondSuccess($request, "Kendaraan '{$namaKendaraan}' berhasil dihapus", 'admin.kendaraan.index');
        } catch (\Exception $e) {
            $errorMessage = str_contains($e->getMessage(), 'foreign key constraint')
                ? 'Data tidak dapat dihapus karena masih digunakan di transaksi lain.'
                : $e->getMessage();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                ], 422);
            }

            $redirectRoute = $isSupir
                ? route('admin.kendaraan.index', ['view' => 'supir'])
                : route('admin.kendaraan.index');

            return redirect($redirectRoute)->with('error', $errorMessage);
        }
    }

    public function getSupirList(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $this->supirService->list($request->input('search')),
        ]);
    }

    public function getKendaraanList(Request $request)
    {
        $aktifOnly = $request->input('aktif_only') === 'true';

        return response()->json([
            'success' => true,
            'data' => $this->kendaraanService->list($request->input('search'), $aktifOnly),
        ]);
    }

    public function validateIdSupir(Request $request)
    {
        $request->validate([
            'id_supir' => 'required|string|max:20',
        ]);

        $exists = $this->supirService->isIdTaken($request->id_supir);

        return response()->json([
            'valid' => !$exists,
            'message' => $exists ? 'ID Supir sudah digunakan' : 'ID Supir tersedia',
        ]);
    }

    public function validatePlatNomor(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|string|max:20',
        ]);

        $exists = $this->kendaraanService->isPlatNomorTaken($request->plat_nomor, $request->input('exclude_id'));

        return response()->json([
            'valid' => !$exists,
            'message' => $exists ? 'Plat nomor sudah digunakan' : 'Plat nomor tersedia',
        ]);
    }

    private function respondSuccess(Request $request, string $message, string $routeName, array $routeParams = [])
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route($routeName, $routeParams)
            ->with('success', $message);
    }

    private function respondError(Request $request, string $message)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return redirect()->back()
            ->withInput()
            ->withErrors(['error' => $message]);
    }
}
