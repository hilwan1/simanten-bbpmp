<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\TimKerja;
use App\Models\Kendaraan;
use App\Models\JenisKendaraan;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PeminjamanKendaraanController extends Controller
{
    public function index(Request $request)
    {
        Log::info('=== PEMINJAMAN KENDARAAN INDEX ===');
        
        // Ambil semua tim kerja untuk dropdown unit kerja
        $timKerja = TimKerja::orderBy('nama_timker')->get();
        Log::info('Tim Kerja loaded: ' . $timKerja->count() . ' items');
        
        // Filter kendaraan berdasarkan tanggal jika ada parameter
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        
        $kendaraan = $this->getAvailableVehicles($tanggalMulai, $tanggalSelesai);
        
        Log::info('Kendaraan loaded: ' . count($kendaraan) . ' items');

        return view('peminjaman.kendaraan', compact('timKerja', 'kendaraan'));
    }

    /**
     * Fungsi untuk mendapatkan kendaraan yang tersedia berdasarkan periode
     */
    private function getAvailableVehicles($tanggalMulai = null, $tanggalSelesai = null)
    {
        try {
            // Mulai query dengan semua kendaraan
            $query = Kendaraan::with('jenis');
            
            // Jika ada tanggal yang diberikan, filter kendaraan yang tersedia pada periode tersebut
            if ($tanggalMulai && $tanggalSelesai) {
                Log::info('Filtering vehicles for date range: ' . $tanggalMulai . ' to ' . $tanggalSelesai);
                
                // Konversi ke Carbon untuk manipulasi tanggal
                $startDate = Carbon::parse($tanggalMulai);
                $endDate = Carbon::parse($tanggalSelesai);
                
                // Subquery: Cari kendaraan yang sedang dipinjam dalam rentang tanggal tersebut
                $bookedVehicleIds = PeminjamanDetail::join('peminjaman', 'peminjaman_detail.id_peminjaman', '=', 'peminjaman.id_peminjaman')
                    ->where(function($q) use ($startDate, $endDate) {
                        // Cari peminjaman yang bertabrakan dengan rentang tanggal yang diminta
                        // Kondisi overlap: start_date <= endDate AND end_date >= startDate
                        $q->where('peminjaman.start_date', '<=', $endDate->format('Y-m-d'))
                          ->where('peminjaman.end_date', '>=', $startDate->format('Y-m-d'));
                    })
                    // Hanya peminjaman yang statusnya DISETUJUI atau sedang DIPROSES
                    ->whereIn('peminjaman.status', ['disetujui', 'pending'])
                    ->pluck('peminjaman_detail.id_kendaraan')
                    ->unique()
                    ->toArray();
                
                Log::info('Booked vehicle IDs (disetujui/pending): ', $bookedVehicleIds);
                
                // Filter kendaraan yang TIDAK dalam daftar kendaraan yang sudah dipinjam (disetujui/pending)
                if (!empty($bookedVehicleIds)) {
                    $query->whereNotIn('id_kendaraan', $bookedVehicleIds);
                }
            } else {
                // Jika tidak ada tanggal yang dipilih, tampilkan semua kendaraan dengan status 'tersedia'
                $query->where('status', 'tersedia');
            }
            
            // Ambil data kendaraan
            $kendaraan = $query->orderBy('id_jenis')
                ->get()
                ->map(function($item) use ($tanggalMulai, $tanggalSelesai) {
                    // Periksa ketersediaan kendaraan untuk periode tertentu
                    $isAvailable = true;
                    
                    if ($tanggalMulai && $tanggalSelesai) {
                        $isAvailable = $this->checkVehicleAvailabilityForPeriod(
                            $item->id_kendaraan, 
                            $tanggalMulai, 
                            $tanggalSelesai
                        );
                    }
                    
                    return [
                        'id' => $item->id_kendaraan,
                        'nama' => $item->nama_kendaraan . ' - ' . $item->plat_nomor,
                        'jenis' => $item->jenis->nama_jenis ?? 'Tidak Diketahui',
                        'gambar' => $this->getVehicleImage($item->jenis->nama_jenis ?? 'default'),
                        'nama_kendaraan' => $item->nama_kendaraan,
                        'plat_nomor' => $item->plat_nomor,
                        'status' => $isAvailable ? 'tersedia' : 'dipinjam' // Status dinamis berdasarkan periode
                    ];
                })
                ->toArray();
            
            Log::info('Available vehicles found: ' . count($kendaraan));
            
            return $kendaraan;
            
        } catch (\Exception $e) {
            Log::error('Error in getAvailableVehicles: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return [];
        }
    }

    /**
     * PERUBAHAN: Fungsi untuk mengecek ketersediaan kendaraan untuk periode tertentu
     */
    private function checkVehicleAvailabilityForPeriod($vehicleId, $startDate, $endDate)
    {
        try {
            $vehicle = Kendaraan::find($vehicleId);
            
            if (!$vehicle) {
                return false;
            }
            
            // Cek apakah kendaraan sudah dipinjam dalam rentang tanggal tersebut dengan status disetujui/pending
            $isBookedInPeriod = PeminjamanDetail::join('peminjaman', 'peminjaman_detail.id_peminjaman', '=', 'peminjaman.id_peminjaman')
                ->where('peminjaman_detail.id_kendaraan', $vehicleId)
                ->where(function($q) use ($startDate, $endDate) {
                    // Kondisi overlap
                    $q->where('peminjaman.start_date', '<=', $endDate)
                      ->where('peminjaman.end_date', '>=', $startDate);
                })
                ->whereIn('peminjaman.status', ['disetujui', 'pending'])
                ->exists();
            
            // Jika ada booking yang overlap dengan status disetujui/pending, kendaraan tidak tersedia
            if ($isBookedInPeriod) {
                return false;
            }
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Error in checkVehicleAvailabilityForPeriod: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get vehicle image based on jenis
     */
    private function getVehicleImage($jenis)
    {
        $imageMap = [
            'Sedan' => 'images/kendaraan/sedan.png',
            'Micro Bus' => 'images/kendaraan/micro-bus.png',
            'Minibus' => 'images/kendaraan/minibus.png',
            'Pickup' => 'images/kendaraan/pickup.png',
            'Sepeda Motor' => 'images/kendaraan/sepeda-motor.png',
            'Kendaraan Bermotor Beroda Dua Lainnya' => 'images/kendaraan/motor.png',
            'Mobil Work Shop/Services' => 'images/kendaraan/truck.png',
        ];

        return $imageMap[$jenis] ?? 'images/kendaraan/default-vehicle.png';
    }

    /**
     * API untuk mendapatkan kendaraan tersedia berdasarkan tanggal
     */
    public function getAvailableVehiclesByDate(Request $request)
    {
        Log::info('=== GET AVAILABLE VEHICLES BY DATE ===');
        Log::info('Request data: ', $request->all());
        
        try {
            $validated = $request->validate([
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            ]);
            
            $kendaraan = $this->getAvailableVehicles(
                $validated['tanggal_mulai'],
                $validated['tanggal_selesai']
            );
            
            Log::info('Returning ' . count($kendaraan) . ' available vehicles');
            
            return response()->json([
                'success' => true,
                'kendaraan' => $kendaraan,
                'count' => count($kendaraan)
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('VALIDATION ERROR: ', $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('ERROR in getAvailableVehiclesByDate: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getPegawaiByTimKerja(Request $request)
    {
        Log::info('=== GET PEGAWAI BY TIM KERJA ===');
        Log::info('Request data: ', $request->all());
        
        try {
            // Ambil pegawai berdasarkan tim kerja
            $pegawai = Pegawai::where('id_timker', $request->id_timker)
                ->orderBy('nama_lengkap')
                ->get(['id_pegawai', 'nama_lengkap', 'nip']);
            
            Log::info('Pegawai found: ' . $pegawai->count() . ' items');
            Log::info('Pegawai data: ', $pegawai->toArray());
            
            return response()->json($pegawai);
        } catch (\Exception $e) {
            Log::error('ERROR in getPegawaiByTimKerja: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        Log::info('=== PEMINJAMAN KENDARAAN STORE ===');
        Log::info('Request method: ' . $request->method());
        Log::info('Request data: ', $request->all());
        
        try {
            // Validasi data
            Log::info('Starting validation...');
            $validated = $request->validate([
                'id_pegawai' => 'required|exists:pegawai,id_pegawai',
                'id_timker' => 'required|exists:timker,id_timker',
                'kendaraan_id' => 'required|array|min:1',
                'kendaraan_id.*' => 'exists:kendaraan,id_kendaraan',
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'keperluan' => 'required|string|max:500',
                'supir_kendaraan' => 'nullable|array', // Supir per kendaraan (opsional)
                'supir_kendaraan.*' => 'nullable|exists:supir,id_supir', // Validasi setiap supir
            ]);
            
            Log::info('Validation passed');
            Log::info('Validated data: ', $validated);

            // Validasi tambahan: pastikan kendaraan masih tersedia pada periode tersebut
            $kendaraanIds = $validated['kendaraan_id'];
            $startDate = $validated['tanggal_mulai'];
            $endDate = $validated['tanggal_selesai'];
            
            foreach ($kendaraanIds as $kendaraanId) {
                $isAvailable = $this->checkVehicleAvailabilityForPeriod($kendaraanId, $startDate, $endDate);
                
                if (!$isAvailable) {
                    $kendaraan = Kendaraan::find($kendaraanId);
                    $vehicleName = $kendaraan ? $kendaraan->nama_kendaraan . ' (' . $kendaraan->plat_nomor . ')' : 'Kendaraan ID ' . $kendaraanId;
                    
                    Log::error('Vehicle not available: ' . $vehicleName);
                    
                    return redirect()->back()
                        ->with('error', 'Kendaraan ' . $vehicleName . ' sudah tidak tersedia pada periode tersebut. Silakan refresh halaman dan pilih kendaraan lain.')
                        ->withInput();
                }
            }
            
            Log::info('All selected vehicles are available for the date range');

            DB::beginTransaction();
            Log::info('Transaction started');
            
            try {
                // Generate ID peminjaman
                $idPeminjaman = 'PMJ-' . date('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
                Log::info('Generated ID Peminjaman: ' . $idPeminjaman);
                
                // Simpan ke tabel peminjaman
                Log::info('Creating Peminjaman record...');
                $peminjaman = Peminjaman::create([
                    'id_peminjaman' => $idPeminjaman,
                    'id_pegawai' => $validated['id_pegawai'],
                    'start_date' => $validated['tanggal_mulai'],
                    'end_date' => $validated['tanggal_selesai'],
                    'keperluan' => $validated['keperluan'],
                    'status' => 'pending'
                ]);
                Log::info('Peminjaman created: ', $peminjaman->toArray());
                
                // Simpan ke tabel peminjaman_detail untuk setiap kendaraan
                $supirKendaraan = $validated['supir_kendaraan'] ?? [];
                
                Log::info('Processing ' . count($kendaraanIds) . ' kendaraan(s)');
                
                foreach ($kendaraanIds as $kendaraanId) {
                    Log::info('Creating PeminjamanDetail for kendaraan ID: ' . $kendaraanId);
                    
                    // Ambil supir untuk kendaraan ini (jika ada)
                    $supirId = $supirKendaraan[$kendaraanId] ?? null;
                    
                    $detail = PeminjamanDetail::create([
                        'id_peminjaman' => $idPeminjaman,
                        'id_kendaraan' => $kendaraanId,
                        'id_supir' => $supirId // Supir per kendaraan
                    ]);
                    Log::info('PeminjamanDetail created for kendaraan ' . $kendaraanId . ' with driver: ' . ($supirId ?? 'none'));
                    
                    // Update status kendaraan menjadi 'dipinjam'
                    $updated = Kendaraan::where('id_kendaraan', $kendaraanId)
                        ->update(['status' => 'dipinjam']);
                    Log::info('Vehicle status updated for ID ' . $kendaraanId . ': ' . $updated . ' row(s)');
                }
                
                DB::commit();
                Log::info('Transaction committed successfully');
                
                $jumlahKendaraan = count($kendaraanIds);
                $successMessage = "Permohonan peminjaman untuk $jumlahKendaraan kendaraan berhasil dikirim! Status akan segera diproses.";
                
                return redirect()->route('peminjaman.kendaraan')
                    ->with('success', $successMessage);

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('ERROR in transaction: ' . $e->getMessage());
                Log::error('Stack trace: ' . $e->getTraceAsString());
                
                return redirect()->route('peminjaman.kendaraan')
                    ->with('error', 'Gagal mengirim permohonan: ' . $e->getMessage());
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('VALIDATION ERROR: ', $e->errors());
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            Log::error('ERROR in store method: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('peminjaman.kendaraan')
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Fungsi untuk mengecek ketersediaan kendaraan
     */
    private function checkVehicleAvailability($vehicleId, $startDate, $endDate)
    {
        try {
            $vehicle = Kendaraan::find($vehicleId);
            
            if (!$vehicle) {
                return false;
            }
            
            // Cek apakah kendaraan sudah dipinjam dalam rentang tanggal tersebut dengan status disetujui/diproses
            $existingBooking = PeminjamanDetail::join('peminjaman', 'peminjaman_detail.id_peminjaman', '=', 'peminjaman.id_peminjaman')
                ->where('peminjaman_detail.id_kendaraan', $vehicleId)
                ->where(function($q) use ($startDate, $endDate) {
                    // Kondisi overlap
                    $q->where('peminjaman.start_date', '<=', $endDate)
                      ->where('peminjaman.end_date', '>=', $startDate);
                })
                // PERUBAHAN: Hanya status disetujui dan diproses yang menghalangi peminjaman baru
                ->whereIn('peminjaman.status', ['disetujui', 'dipending'])
                ->exists();
            
            if ($existingBooking) {
                Log::info('Vehicle ' . $vehicleId . ' is already booked for the selected date range (status: disetujui/diproses)');
                return false;
            }
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Error in checkVehicleAvailability: ' . $e->getMessage());
            return false;
        }
    }
}