@extends('layouts.admin2')

@section('title', 'Rekap Peminjaman Kendaraan - Admin')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-angle-right text-gray-400"></i>
        <span class="ml-1 text-gray-700">Rekap Peminjaman Kendaraan</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">

    <!-- FILTER -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
        <h2 class="text-lg font-semibold mb-4">Filter Periode Rekap</h2>

        <form action="{{ route('admin.rekap-peminjaman.preview') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">

                <div class="md:col-span-3">
                    <label class="text-sm font-medium">Dari Tanggal *</label>
                    <input type="date" name="tanggal_awal"
                        value="{{ request('tanggal_awal') }}"
                        class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <div class="md:col-span-3">
                    <label class="text-sm font-medium">Sampai Tanggal *</label>
                    <input type="date" name="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}"
                        class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <div class="md:col-span-3 flex items-end">
                    <button class="w-full bg-blue-600 text-white rounded-lg px-4 py-2">
                        <i class="fas fa-search mr-1"></i> Tampilkan
                    </button>
                </div>

                <div class="md:col-span-3 flex items-end">
                    <a href="{{ route('admin.rekap-peminjaman.index') }}"
                       class="w-full bg-gray-200 text-center rounded-lg px-4 py-2">
                        Clear
                    </a>
                </div>

            </div>
        </form>
    </div>

    <!-- TABEL -->
    @if(isset($data) && $data->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="px-6 py-4 border-b bg-gray-50">
            <h2 class="font-semibold">Preview Rekap Peminjaman Kendaraan</h2>
            <p class="text-sm text-gray-600">
                Periode:
                {{ \Carbon\Carbon::parse($tanggal_awal)->translatedFormat('d F Y') }}
                -
                {{ \Carbon\Carbon::parse($tanggal_akhir)->translatedFormat('d F Y') }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-xs">Kode</th>
                        <th class="px-6 py-3 text-xs">Tanggal</th>
                        <th class="px-6 py-3 text-xs">Pegawai</th>
                        <th class="px-6 py-3 text-xs">Keperluan</th>
                        <th class="px-6 py-3 text-xs">Kendaraan</th>
                        <th class="px-6 py-3 text-xs">Supir</th>
                        <th class="px-6 py-3 text-xs">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                @foreach ($data as $p)
                    <tr class="hover:bg-gray-50">

                        <!-- KODE -->
                        <td class="px-6 py-3 font-medium">
                            {{ $p->id_peminjaman }}
                        </td>

                        <!-- TANGGAL -->
                        <td class="px-6 py-3">
                            {{ $p->start_date?->translatedFormat('d F Y') }}
                        </td>

                        <!-- PEGAWAI -->
                        <td class="px-6 py-3">
                            {{ $p->pegawai->nama_lengkap }}
                        </td>

                        <!-- KEPERLUAN -->
                        <td class="px-6 py-3">
                            {{ $p->keperluan }}
                        </td>

                        <!-- KENDARAAN -->
                        <td class="px-6 py-3">
                            @foreach($p->detail as $d)
                                <div>
                                    {{ $d->kendaraan->nama_kendaraan }}
                                    <span class="text-xs text-gray-400">
                                        ({{ $d->kendaraan->nomor_polisi }})
                                    </span>
                                </div>
                            @endforeach
                        </td>

                        <!-- SUPIR -->
                        <td class="px-6 py-3">
                            @foreach($p->detail as $d)
                                <div>
                                    {{ $d->supir->nama_supir ?? '—' }}
                                </div>
                            @endforeach
                        </td>

                        <!-- STATUS -->
                        <td class="px-6 py-3">
                            @if($p->status === 'diajukan')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Diajukan</span>
                            @elseif($p->status === 'disetujui')
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Disetujui</span>
                            @elseif($p->status === 'ditolak')
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Ditolak</span>
                            @endif
                        </td>

                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @else
        <div class="bg-white rounded-xl border p-8 text-center text-gray-500">
            Silakan pilih periode tanggal untuk melihat rekap peminjaman kendaraan.
        </div>
    @endif

</div>
@endsection
