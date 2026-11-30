<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Kategori;
use App\Models\Pegawai;
use App\Models\Permintaan;
use App\Models\TimKerja;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PermintaanService
{
    public const ROLE_PJ = 'PJ Permintaan Barang';

    public function getInitialFormData(int|string|null $selectedTimKerja): array
    {
        $kategori = Kategori::all();
        $timKerja = TimKerja::all();
        $pegawai = $selectedTimKerja
            ? $this->getPjPegawaiByTimKerja($selectedTimKerja)
            : collect();

        return compact('kategori', 'timKerja', 'pegawai');
    }

    public function getPjPegawaiByTimKerja(int|string $idTimker): Collection
    {
        return Pegawai::where('id_timker', $idTimker)
            ->whereHas('roles', static function ($q) {
                $q->where('nama_role', self::ROLE_PJ);
            })
            ->get();
    }

    public function getPegawaiDetail(int|string $idPegawai): ?array
    {
        $pegawai = Pegawai::with('timKerja')->find($idPegawai);
        if (!$pegawai) {
            return null;
        }

        return [
            'nama_lengkap' => $pegawai->nama_lengkap,
            'nip' => $pegawai->nip,
            'email' => $pegawai->email,
            'no_hp' => $pegawai->no_hp,
            'tim_kerja' => $pegawai->timKerja->nama_timker ?? 'Tidak diketahui',
        ];
    }

    public function getBarangByKategori(int|string $idKategori): Collection
    {
        return Barang::where('id_kategori', $idKategori)->get();
    }

    public function searchBarang(?string $kategoriId, ?string $keyword): Collection
    {
        $query = Barang::query();

        if ($kategoriId !== null && $kategoriId !== '') {
            $query->where('id_kategori', $kategoriId);
        }

        if ($keyword !== null && $keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_barang', 'like', '%' . $keyword . '%')
                    ->orWhere('kode_barang', 'like', '%' . $keyword . '%');
            });
        }

        return $query->get();
    }

    public function submitPermintaan(array $validated): array
    {
        return DB::transaction(function () use ($validated) {
            // Lock the latest row because kode_permintaan is assigned manually (non-auto-increment).
            $lastPermintaan = Permintaan::orderBy('kode_permintaan', 'desc')
                ->lockForUpdate()
                ->first();
            $nextKode = ($lastPermintaan ? (int) $lastPermintaan->kode_permintaan : 0) + 1;

            $permintaan = new Permintaan();
            $permintaan->kode_permintaan = $nextKode;
            $permintaan->id_pegawai = $validated['id_pegawai'];
            $permintaan->tanggal = $validated['tanggal_permintaan'];
            $permintaan->total_barang = count($validated['barang']);
            $permintaan->status = 'diproses';
            $permintaan->keterangan = 'Permintaan baru dibuat';
            $permintaan->save();

            foreach ($validated['barang'] as $item) {
                DetailPermintaan::create([
                    'kode_permintaan' => $nextKode,
                    'kode_barang' => $item['kode'],
                    'jumlah' => $item['jumlah'],
                ]);
            }

            return [
                'permintaan' => $permintaan,
                'kode_permintaan' => $nextKode,
                'kode_display' => 'PR-' . str_pad((string) $nextKode, 3, '0', STR_PAD_LEFT),
            ];
        });
    }

    public function getRiwayatData(int|string $idPegawai, array $filters): array
    {
        $pegawai = Pegawai::find($idPegawai);

        $query = Permintaan::where('id_pegawai', $idPegawai)
            ->whereIn('status', ['diterima', 'ditolak', 'diinput'])
            ->with(['detailPermintaan' => static fn ($q) => $q->with('barang'), 'pegawai'])
            ->orderBy('tanggal', 'desc');

        if (!empty($filters['filter_status'])) {
            $statusMapping = [
                'approved' => 'diterima',
                'rejected' => 'ditolak',
            ];

            if (isset($statusMapping[$filters['filter_status']])) {
                $mapped = $statusMapping[$filters['filter_status']];
                if ($mapped === 'diterima') {
                    $query->whereIn('status', ['diterima', 'diinput']);
                } else {
                    $query->where('status', $mapped);
                }
            }
        }

        $this->applyDateRangeFilter($query, $filters);

        $riwayat = $query->paginate(10);

        $statistics = [
            'total' => Permintaan::where('id_pegawai', $idPegawai)->whereIn('status', ['diterima', 'ditolak', 'diinput'])->count(),
            'diterima' => Permintaan::where('id_pegawai', $idPegawai)->whereIn('status', ['diterima', 'diinput'])->count(),
            'ditolak' => Permintaan::where('id_pegawai', $idPegawai)->where('status', 'ditolak')->count(),
        ];

        return compact('pegawai', 'riwayat', 'statistics');
    }

    /**
     * Format riwayat records for the AJAX status/history JSON payload.
     */
    public function formatRiwayat(iterable $riwayat): array
    {
        $items = [];

        foreach ($riwayat as $item) {
            $totalItem = $item->detailPermintaan->sum('jumlah');
            $displayStatus = $item->status === 'diinput' ? 'diterima' : $item->status;

            $items[] = [
                'id' => $item->kode_permintaan,
                'kode_referensi' => 'PR-' . Carbon::parse($item->tanggal)->format('Ym') . '-' . str_pad((string) $item->kode_permintaan, 4, '0', STR_PAD_LEFT),
                'tanggal' => $item->tanggal,
                'jumlah_barang' => $item->total_barang,
                'total_item' => $totalItem,
                'status' => $displayStatus,
                'status_asli' => $item->status,
                'keterangan' => $item->keterangan ?? 'Tidak ada keterangan',
                'nama_pemohon' => $item->pegawai->nama_lengkap ?? 'Tidak diketahui',
                'nip' => $item->pegawai->nip ?? '-',
                'email' => $item->pegawai->email ?? '-',
                'barang' => $item->detailPermintaan->map(static fn ($detail) => [
                    'kode' => $detail->kode_barang,
                    'nama' => $detail->barang->nama_barang ?? 'Tidak diketahui',
                    'jumlah' => $detail->jumlah,
                    'satuan' => $detail->barang->satuan ?? '-',
                ])->values()->all(),
            ];
        }

        return $items;
    }

    public function getDaftarBarangPaginated(array $filters, int $perPage = 12): array
    {
        $kategori = Kategori::all();
        $query = $this->buildBarangQuery($filters);

        if (isset($filters['status']) && $filters['status'] !== null && $filters['status'] !== '') {
            if ($filters['status'] === 'tersedia') {
                $query->where('stock', '>', 0);
            } elseif ($filters['status'] === 'tidak_tersedia') {
                $query->where('stock', '<=', 0);
            }
        }

        $barang = $query->paginate($perPage);

        return [
            'kategori' => $kategori,
            'barang' => $barang,
            'totalBarang' => Barang::count(),
            'barangTersedia' => Barang::where('stock', '>', 0)->count(),
            'barangTidakTersedia' => Barang::where('stock', '<=', 0)->count(),
        ];
    }

    public function getDaftarBarangList(array $filters): array
    {
        return $this->buildBarangQuery($filters)
            ->get()
            ->map(static fn ($item) => [
                'kode_barang' => $item->kode_barang,
                'nama_barang' => $item->nama_barang,
                'satuan' => $item->satuan,
                'status' => $item->stock > 0 ? 'Tersedia' : 'Tidak Tersedia',
                'kategori' => $item->kategori->nama_kategori ?? 'Tidak diketahui',
                'warna_status' => $item->stock > 0 ? 'green' : 'red',
            ])
            ->all();
    }

    public function getTimKerjaList(): Collection
    {
        return TimKerja::all();
    }

    private function applyDateRangeFilter($query, array $filters): void
    {
        if (!empty($filters['filter_tanggal_dari'])) {
            $query->whereDate('tanggal', '>=', $filters['filter_tanggal_dari']);
        }

        if (!empty($filters['filter_tanggal_sampai'])) {
            $query->whereDate('tanggal', '<=', $filters['filter_tanggal_sampai']);
        }
    }

    private function buildBarangQuery(array $filters)
    {
        $query = Barang::with('kategori')->orderBy('nama_barang', 'asc');

        if (!empty($filters['kategori'])) {
            $query->where('id_kategori', $filters['kategori']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(static function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                    ->orWhere('kode_barang', 'like', '%' . $search . '%');
            });
        }

        return $query;
    }
}
