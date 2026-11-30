<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Kendaraan;
use App\Models\Permintaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Method untuk menampilkan dashboard admin
    public function dashboard(Request $request)
    {
        $request->session()->forget('admin_public_view');

        // Ambil data admin dari session
        $adminData = [
            'name' => $request->session()->get('user_name'),
            'email' => $request->session()->get('user_email'),
            'nip' => $request->session()->get('user_nip'),
            'unit_kerja' => $request->session()->get('user_unit_kerja')
        ];
        
        // Ambil statistik untuk dashboard admin
        $stats = [
            'total_users' => DB::table('users')->count(),
            'total_admins' => DB::table('admins')->count(),
            'total_permintaan' => DB::table('permintaan')->count(),
            'permintaan_pending' => DB::table('permintaan')->where('status', 'pending')->count(),
            'permintaan_disetujui' => DB::table('permintaan')->where('status', 'approved')->count(),
            'permintaan_ditolak' => DB::table('permintaan')->where('status', 'rejected')->count(),
        ];
        
        // AMBIL DATA STATISTIK BARU
        $countBarang = Barang::count();
        $countKendaraan = Kendaraan::count();
        $countPermintaan = Permintaan::where('status', 'diproses')->count();
        $countSelesai = Permintaan::whereIn('status', ['diterima', 'ditolak', 'diinput'])->count();
        
        // Ambil data kategori dari database
        $kategoriData = Kategori::withCount('barang')->get();
        
        // Hitung persentase
        $totalBarang = $countBarang;
        $kategoriWithPercentage = $kategoriData->map(function($kategori) use ($totalBarang) {
            $percentage = $totalBarang > 0 ? round(($kategori->barang_count / $totalBarang) * 100, 1) : 0;
            return [
                'nama' => $kategori->nama_kategori,
                'jumlah' => $kategori->barang_count,
                'percentage' => $percentage
            ];
        });
        
        // AMBIL DATA STATISTIK PERMINTAAN YANG TELAH DIPROSES PER BULAN
        $tahunIni = date('Y');
        $tahunLalu = date('Y') - 1;
        
        // Data tahun ini (2024)
        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        
        // Query untuk mendapatkan permintaan yang telah diproses per bulan tahun ini
        $permintaanPerBulanTahunIni = Permintaan::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereIn('status', ['diterima', 'ditolak', 'diinput'])
            ->whereYear('tanggal', $tahunIni)
            ->groupBy(DB::raw('MONTH(tanggal)'))
            ->orderBy('bulan')
            ->get()
            ->pluck('total', 'bulan')
            ->toArray();
        
        // Query untuk mendapatkan permintaan yang telah diproses per bulan tahun lalu
        $permintaanPerBulanTahunLalu = Permintaan::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereIn('status', ['diterima', 'ditolak', 'diinput'])
            ->whereYear('tanggal', $tahunLalu)
            ->groupBy(DB::raw('MONTH(tanggal)'))
            ->orderBy('bulan')
            ->get()
            ->pluck('total', 'bulan')
            ->toArray();
        
        // Format data untuk chart
        $dataTahunIni = [];
        $dataTahunLalu = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $dataTahunIni[] = $permintaanPerBulanTahunIni[$i] ?? 0;
            $dataTahunLalu[] = $permintaanPerBulanTahunLalu[$i] ?? 0;
        }
        
        $chartData = [
            'labels' => $bulanLabels,
            'tahun_ini' => $dataTahunIni,
            'tahun_lalu' => $dataTahunLalu,
            'tahun_sekarang' => $tahunIni,
            'tahun_kemarin' => $tahunLalu
        ];
        
        // AMBIL DATA AKTIVITAS TERBARU DARI DATABASE
        // 1. Permintaan terbaru yang diproses
        $permintaanTerbaru = Permintaan::with(['pegawai', 'detail_permintaan_user.barang'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // 2. Barang yang baru ditambahkan
        $barangBaru = Barang::with('kategori')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // 3. Riwayat status perubahan
        $aktifitasTerbaru = [];
        
        // Format aktivitas dari permintaan
        foreach ($permintaanTerbaru as $permintaan) {
            $waktu = $permintaan->created_at->diffForHumans();
            $icon = '';
            $bgColor = '';
            $iconClass = '';
            
            switch ($permintaan->status) {
                case 'diterima':
                case 'diinput':
                    $icon = 'fa-check';
                    $bgColor = 'bg-green-100';
                    $iconClass = 'text-green-600';
                    $judul = 'Permintaan Disetujui';
                    break;
                case 'ditolak':
                    $icon = 'fa-times';
                    $bgColor = 'bg-red-100';
                    $iconClass = 'text-red-600';
                    $judul = 'Permintaan Ditolak';
                    break;
                case 'diproses':
                    $icon = 'fa-exclamation';
                    $bgColor = 'bg-amber-100';
                    $iconClass = 'text-amber-600';
                    $judul = 'Permintaan Menunggu';
                    break;
                default:
                    $icon = 'fa-question';
                    $bgColor = 'bg-gray-100';
                    $iconClass = 'text-gray-600';
                    $judul = 'Permintaan Baru';
            }
            
            // Ambil nama barang pertama dari detail permintaan
            $namaBarang = 'Barang';
            if ($permintaan->detail_permintaan_user->count() > 0 && $permintaan->detail_permintaan_user[0]->barang) {
                $namaBarang = $permintaan->detail_permintaan_user[0]->barang->nama_barang;
            }
            
            // Format nama pemohon
            $pemohon = $permintaan->user ? $permintaan->user->nama_lengkap : 'Tidak diketahui';
            
            $aktifitasTerbaru[] = [
                'type' => 'permintaan',
                'icon' => $icon,
                'bgColor' => $bgColor,
                'iconClass' => $iconClass,
                'judul' => $judul,
                'deskripsi' => $namaBarang . ' - Oleh ' . $pemohon,
                'waktu' => $waktu,
                'created_at' => $permintaan->created_at
            ];
        }
        
        // Tambahkan aktivitas barang baru
        foreach ($barangBaru as $barang) {
            $waktu = $barang->created_at->diffForHumans();
            $jumlah = $barang->stock > 0 ? " ({$barang->stock} unit)" : '';
            
            $aktifitasTerbaru[] = [
                'type' => 'barang',
                'icon' => 'fa-plus',
                'bgColor' => 'bg-blue-100',
                'iconClass' => 'text-blue-600',
                'judul' => 'Barang Baru Ditambahkan',
                'deskripsi' => $barang->nama_barang . $jumlah,
                'waktu' => $waktu,
                'created_at' => $barang->created_at
            ];
        }
        
        // Urutkan berdasarkan waktu terbaru
        usort($aktifitasTerbaru, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        // Ambil hanya 4 aktivitas terbaru
        $aktifitasTerbaru = array_slice($aktifitasTerbaru, 0, 4);
        
        // Tambahkan data statistik atau data lainnya yang diperlukan
        return view('admin.dashboard', compact(
            'adminData', 
            'stats',
            'countBarang',
            'countKendaraan',
            'countPermintaan',
            'countSelesai',
            'kategoriWithPercentage',
            'chartData',
            'aktifitasTerbaru' // Tambahkan aktivitas terbaru
        ));
    }

    public function showAdminRegister()
    {
        return view('admin.register-public');
    }
    
    /**
     * Handle register admin (PUBLIC - tidak perlu login)
     */
    public function storeAdmin(Request $request)
    {
        // Validasi sederhana
        $request->validate([
            'nama_lengkap' => 'required',
            'username' => 'required|unique:admins,username',
            'email' => 'required|email|unique:admins,email',
            'nip' => 'required|unique:admins,nip',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password'
        ], [
            'username.unique' => 'Username sudah digunakan',
            'email.unique' => 'Email sudah digunakan',
            'nip.unique' => 'NIP sudah terdaftar',
            'password_confirmation.same' => 'Password tidak cocok'
        ]);
        
        try {
            // Insert langsung ke tabel admins
            DB::table('admins')->insert([
                'nama_lengkap' => $request->nama_lengkap,
                'username' => $request->username,
                'email' => $request->email,
                'nip' => $request->nip,
                'password' => Hash::make($request->password),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            return back()->with('success', '✅ Admin berhasil didaftarkan! Data sudah masuk ke database.');
            
        } catch (\Exception $e) {
            return back()->with('error', '❌ Gagal: ' . $e->getMessage())->withInput();
        }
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
}