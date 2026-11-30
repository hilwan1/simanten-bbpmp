<?php

namespace Tests\Unit;

use App\Services\Admin\AdminAccountService;
use App\Services\Admin\PegawaiService;
use App\Services\PeminjamanKendaraanService;
use App\Services\PermintaanService;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class ServicesRefactorTest extends TestCase
{
    public function test_pegawai_service_decodes_role_ids_from_json_and_array(): void
    {
        $service = new PegawaiService();

        $this->assertSame(['1', '3'], $service->decodeRoleIds('["1","","3"]'));
        $this->assertSame([2, 5], $service->decodeRoleIds([2, null, 5]));
        $this->assertSame([], $service->decodeRoleIds('invalid-json'));
        $this->assertSame([], $service->decodeRoleIds(null));
    }

    public function test_peminjaman_kendaraan_service_maps_vehicle_images_with_fallback(): void
    {
        $service = new PeminjamanKendaraanService();

        $this->assertSame('images/kendaraan/sedan.png', $service->getVehicleImage('Sedan'));
        $this->assertSame('images/kendaraan/sepeda-motor.png', $service->getVehicleImage('Sepeda Motor'));
        $this->assertSame('images/kendaraan/default-vehicle.png', $service->getVehicleImage('Tidak Ada'));
    }

    public function test_permintaan_service_formats_riwayat_and_exposes_pj_role(): void
    {
        $service = new PermintaanService();

        $this->assertSame('PJ Permintaan Barang', PermintaanService::ROLE_PJ);

        $detail = (object) [
            'kode_barang' => 'BRG-01',
            'jumlah' => 4,
            'barang' => (object) ['nama_barang' => 'Kertas A4', 'satuan' => 'Rim'],
        ];
        $row = (object) [
            'kode_permintaan' => 7,
            'tanggal' => '2026-11-15',
            'total_barang' => 1,
            'status' => 'diinput',
            'keterangan' => null,
            'pegawai' => (object) ['nama_lengkap' => 'Budi', 'nip' => '123', 'email' => 'budi@example.test'],
            'detailPermintaan' => new Collection([$detail]),
        ];

        $formatted = $service->formatRiwayat([$row]);

        $this->assertCount(1, $formatted);
        $this->assertSame('PR-202611-0007', $formatted[0]['kode_referensi']);
        $this->assertSame('diterima', $formatted[0]['status']);
        $this->assertSame('diinput', $formatted[0]['status_asli']);
        $this->assertSame(4, $formatted[0]['total_item']);
        $this->assertSame('Tidak ada keterangan', $formatted[0]['keterangan']);
    }

    public function test_admin_account_service_generates_initials(): void
    {
        $service = new AdminAccountService();

        $this->assertSame('AB', $service->getInitials('Admin BMN'));
        $this->assertSame('SI', $service->getInitials('Simanten'));
        $this->assertSame('AD', $service->getInitials('   '));
    }
}
