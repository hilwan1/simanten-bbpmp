@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Cek Status Permintaan</h2>
                <p class="text-gray-600 mt-2">Silakan pilih unit kerja dan pegawai</p>
            </div>
            
            <form action="{{ route('permintaan.status') }}" method="GET">
                @csrf
                
                <!-- Unit Kerja -->
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Unit Kerja</label>
                    <select 
                        name="id_timker" 
                        id="unit-kerja"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        required
                    >
                        <option value="">Pilih Unit Kerja</option>
                        @foreach($timKerja as $tim)
                        <option value="{{ $tim->id_timker }}">{{ $tim->nama_timker }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Pegawai -->
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Nama Pegawai</label>
                    <select 
                        name="id_pegawai" 
                        id="nama-pegawai"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        required
                        disabled
                    >
                        <option value="">Pilih Pegawai</option>
                    </select>
                </div>
                
                <!-- Submit Button -->
                <div class="mt-8">
                    <button 
                        type="submit"
                        class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition duration-300"
                    >
                        Lihat Status Permintaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('unit-kerja').addEventListener('change', function() {
        const timKerjaId = this.value;
        const pegawaiSelect = document.getElementById('nama-pegawai');
        
        if (timKerjaId) {
            fetch(`/permintaan/api/pegawai-by-timkerja/${timKerjaId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        pegawaiSelect.innerHTML = '<option value="">Pilih Pegawai</option>';
                        data.data.forEach(pegawai => {
                            const option = document.createElement('option');
                            option.value = pegawai.id_pegawai;
                            option.textContent = `${pegawai.nama_lengkap} - ${pegawai.nip}`;
                            pegawaiSelect.appendChild(option);
                        });
                        pegawaiSelect.disabled = false;
                    }
                });
        } else {
            pegawaiSelect.innerHTML = '<option value="">Pilih Pegawai</option>';
            pegawaiSelect.disabled = true;
        }
    });
</script>
@endpush
@endsection