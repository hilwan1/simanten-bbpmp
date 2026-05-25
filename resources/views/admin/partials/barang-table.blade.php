@foreach($barang as $item)
<tr class="hover:bg-gray-50">

    <td class="table-cell px-6 py-3">
        {{ $loop->iteration }}
    </td>

    <td class="table-cell px-6 py-3">
        {{ substr($item->kode_barang, 0, 6) }}
    </td>

    <td class="table-cell px-6 py-3">
        {{ $item->nama_barang }}
    </td>

    <td class="table-cell px-6 py-3">
        {{ $item->satuan }}
    </td>

    <td class="table-cell px-6 py-3">
        {{ $item->kategori?->nama_kategori }}
    </td>

    <td class="table-cell px-6 py-3">
        <span class="px-3 py-1 rounded-full text-sm
            {{ $item->stock >= 10 ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
            {{ $item->stock }}
        </span>
    </td>

   <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
    <div class="flex items-center gap-3">
        {{-- Tombol Edit --}}
        <button
            onclick="openEditModal(this)"
            data-kode="{{ $item->kode_barang }}"
            data-nama="{{ $item->nama_barang }}"
            data-satuan="{{ $item->satuan }}"
            data-stock="{{ $item->stock }}"
            data-kategori="{{ $item->id_kategori }}"
            class="bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2"
            title="Edit Barang"
        >
            <i class="fas fa-edit"></i>
            <span class="hidden sm:inline">Edit</span>
        </button>

        {{-- Tombol Hapus --}}
        <button
            onclick="openDeleteModal(this)"
            data-kode="{{ $item->kode_barang }}"
            class="bg-red-50 hover:bg-red-100 text-red-700 px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2"
            title="Hapus Barang"
        >
            <i class="fas fa-trash"></i>
            <span class="hidden sm:inline">Hapus</span>
        </button>
    </div>
</td>

</tr>
@endforeach
