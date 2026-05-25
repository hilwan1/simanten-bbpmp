@extends('layouts.admin2')

@section('title', 'Riwayat Peminjaman Kendaraan')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <i class="fas fa-angle-right text-gray-400"></i>
        <span class="ml-1 text-gray-700">Riwayat Peminjaman</span>
    </div>
</li>
@endsection

@section('main-content')
<div class="space-y-6">

    <!-- FILTER -->
    <div class="bg-white rounded-xl shadow-md">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Filter Riwayat Peminjaman</h3>
        </div>

        <div class="p-6">
            <form method="GET" action="{{ route('admin.peminjaman.riwayat') }}">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>
                        <label class="text-sm font-medium">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                               class="w-full border rounded-lg px-4 py-2">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                               class="w-full border rounded-lg px-4 py-2">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Cari</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Nama pegawai / kendaraan"
                               class="w-full border rounded-lg px-4 py-2">
                    </div>

                    <div class="flex items-end gap-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full">
                            <i class="fas fa-filter"></i> Terapkan
                        </button>
                        <a href="{{ route('admin.peminjaman.riwayat') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded-lg w-full text-center">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b flex justify-between">
            <h3 class="text-lg font-semibold">Riwayat Peminjaman</h3>
            <span class="text-sm text-gray-500">
                {{ $peminjaman->total() }} data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pegawai</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keperluan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kendaraan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supir</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($peminjaman as $p)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $p->id_peminjaman }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex flex-col">
                                <span>{{ $p->start_date->format('d M Y') }}</span>
                                <span class="text-gray-400 text-xs">s/d</span>
                                <span>{{ $p->end_date->format('d M Y') }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $p->pegawai->nama_lengkap ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $p->keperluan }}
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <ul class="space-y-1">
                                @foreach($p->detail as $d)
                                    <li class="flex items-center gap-2">
                                        <i class="fas fa-car text-gray-400 text-xs"></i>
                                        {{ $d->kendaraan->nama_kendaraan ?? '-' }}
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <ul class="space-y-1">
                                @foreach($p->detail as $d)
                                    <li class="flex items-center gap-2">
                                        <i class="fas fa-user text-gray-400 text-xs"></i>
                                        {{ $d->supir->nama_supir ?? '-' }}
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                @if($p->status=='diproses') bg-yellow-100 text-yellow-800
                                @elseif($p->status=='disetujui') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-gray-500">
                            <i class="fas fa-archive text-3xl mb-2"></i><br>
                            Belum ada riwayat peminjaman
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t">
            {{ $peminjaman->links() }}
        </div>
    </div>
</div>
@endsection
