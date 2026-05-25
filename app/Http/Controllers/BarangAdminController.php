<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BarangExport;

use Illuminate\Http\Request;

class BarangAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function daftarbarang(Request $request)
    {
        $kategori = Kategori::all();

        $barang = Barang::with('kategori')
            ->when($request->search, function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%')
                ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
            })
            ->when($request->kategori, function ($q) use ($request) {
                $q->where('id_kategori', $request->kategori);
            })
            ->paginate(10)
            ->withQueryString();

        return view('admin.barang', compact('barang', 'kategori'));
    }
    public function searchAjax(Request $request)
    {
        $barang = Barang::with('kategori')
            ->when($request->search, function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%')
                ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
            })
            ->when($request->kategori, function ($q) use ($request) {
                $q->where('id_kategori', $request->kategori);
            })
            ->limit(50)
            ->get();

        return response()->json([
            'html' => view('admin.partials.barang-table', compact('barang'))->render()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|string|unique:barang,kode_barang',
            'nama_barang' => 'required|string',
            'satuan' => 'required|string',
            'stock' => 'required|numeric',
            'stat_barang' => 'required|numeric',
            'id_kategori' => 'required|exists:kategori,id_kategori',
        ]);

        Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'stock' => $request->stock,
            'stat_barang' => $request->stat_barang,
            'id_kategori' => $request->id_kategori,
        ]);

        return back()->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, $kode_barang)
    {
        $request->validate([
            'nama_barang' => 'required|string',
            'satuan' => 'required|string',
            'stock' => 'required|numeric',
            'stat_barang' => 'required',
            'id_kategori' => 'required|exists:kategori,id_kategori',
        ]);
        Barang::where('kode_barang', $kode_barang)->update([
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'stock' => $request->stock,
            'stat_barang' => $request->stat_barang,
            'id_kategori' => $request->id_kategori,
        ]);

        return back()->with('success', 'Data barang berhasil diperbarui!');
    }
    public function destroy($kode_barang)
{
    Barang::where('kode_barang', $kode_barang)->delete();

    return back()->with('success', 'Barang berhasil dihapus.');
}


    public function ajaxStore(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return response()->json([
            'id_kategori' => $kategori->id_kategori,
            'nama_kategori' => $kategori->nama_kategori
        ]);
    }

    public function exportPdf(Request $request)
    {
        $barang = Barang::with('kategori')
            ->when($request->search, fn($q) =>
                $q->where('nama_barang', 'like', '%'.$request->search.'%')
            )
            ->when($request->kategori, fn($q) =>
                $q->where('id_kategori', $request->kategori)
            )
            ->get()
            ->sortBy(fn($item) => substr(strval($item->kode_barang), 6))
            ->values(); // reset index seperti Excel

        $pdf = Pdf::loadView('admin.print_barang', compact('barang'))
            ->setPaper('A4', 'landscape'); // landscape biar rapi kaya excel

        return $pdf->stream('data-barang.pdf');
    }


    public function exportExcel(Request $request)
{
    return Excel::download(new BarangExport($request), 'data-barang.xlsx');
}


}
