<?php

namespace App\Exports;

use App\Models\Permintaan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeSheet;
use Maatwebsite\Excel\Excel as ExcelExcel;


class RekapTimKerjaExport implements 
    FromCollection, 
    WithStyles, 
    ShouldAutoSize,
    WithEvents
{
    protected $tanggalAwal;
    protected $tanggalAkhir;
    protected $rows = [];

    public function __construct($tanggalAwal, $tanggalAkhir)
    {
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection()
    {
        $this->rows = [];

        // === JUDUL ===
        $this->rows[] = ['Rekap Permintaan Barang Tim Kerja', ''];
        $this->rows[] = [
            'Periode: ' .
            \Carbon\Carbon::parse($this->tanggalAwal)->translatedFormat('d F Y') .
            ' - ' .
            \Carbon\Carbon::parse($this->tanggalAkhir)->translatedFormat('d F Y'),
            ''
        ];
        $this->rows[] = ['', ''];

        $data = Permintaan::with(['pegawai.timKerja', 'detail.barang'])
            ->whereBetween('tanggal', [$this->tanggalAwal, $this->tanggalAkhir])
            ->whereIn('status', ['diinput', 'diterima'])
            ->get()
            ->groupBy(function ($p) {
                return optional(
                    optional($p->pegawai)->timKerja
                )->nama_timker ?? '-';
            });

        $grandTotal = 0;

        foreach ($data as $unitKerja => $permintaans) {

            $this->rows[] = ['TIM KERJA: ' . strtoupper($unitKerja), ''];

            $subtotalTim = 0;

            foreach ($permintaans->groupBy('id_pegawai') as $userItems) {

                $pegawai = $userItems->first()->pegawai;
                $namaUser = $pegawai->nama_lengkap ?? '-';


                $this->rows[] = ['Nama Pemohon: ' . $namaUser, ''];
                $this->rows[] = ['Nama Barang', 'Jumlah'];

                $barang = collect();

                foreach ($userItems as $permintaan) {
                    foreach ($permintaan->detail as $detail) {
                        $barang->push([
                            'nama' => $detail->barang->nama_barang ?? '-',
                            'jumlah' => $detail->jumlah
                        ]);
                    }
                }

                $subtotalUser = 0;

                foreach ($barang->groupBy('nama') as $nama => $items) {
                    $total = $items->sum('jumlah');

                    $this->rows[] = [$nama, $total];
                    $subtotalUser += $total;
                    $grandTotal += $total;
                }

                $this->rows[] = ['Subtotal ' . $namaUser, $subtotalUser];
                $this->rows[] = ['', ''];

                $subtotalTim += $subtotalUser;
            }

            $this->rows[] = ['TOTAL ' . strtoupper($unitKerja), $subtotalTim];
            $this->rows[] = ['', ''];
        }

        $this->rows[] = ['TOTAL KESELURUHAN', $grandTotal];

        return collect($this->rows);
    }



    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        // Lebarkan kolom
        $sheet->getColumnDimension('A')->setWidth(width: 45);
        $sheet->getColumnDimension('B')->setWidth(15);

        for ($row = 1; $row <= $highestRow; $row++) {
            $value = $sheet->getCell("A{$row}")->getValue();

            // Judul utama
            if ($row === 1) {
                
                $sheet->getStyle("A1")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16],
                    'alignment' => ['horizontal' => 'center']
                ]);
            }

            // Subjudul
            if ($row === 2) {
                $sheet->mergeCells("A2:B2");
                $sheet->getStyle("A2")->applyFromArray([
                    'alignment' => ['horizontal' => 'center'],
                    'font' => ['italic' => true]
                ]);
            }

            // Header Tim
            if (str_starts_with($value, 'TIM KERJA')) {
                $sheet->mergeCells("A{$row}:B{$row}");
                $sheet->getStyle("A{$row}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'E5E7EB']
                    ]
                ]);
            }

            // Subtotal / Total
            if (str_starts_with($value, 'TOTAL')) {
                $sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
                    'font' => ['bold' => true],
                    'borders' => [
                        'top' => ['borderStyle' => Border::BORDER_THICK]
                    ]
                ]);
            }

            // Border data
            if (is_numeric($sheet->getCell("B{$row}")->getValue())) {
                $sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN
                        ]
                    ]
                ]);
            }
        }
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function (BeforeSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Landscape + A4
                $sheet->getPageSetup()
                    ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
                    ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);

                // Scaling agar full page
                $sheet->getPageSetup()->setScale(115);

                // Margin
                $sheet->getPageMargins()
                    ->setTop(0.5)
                    ->setBottom(0.5)
                    ->setLeft(0.5)
                    ->setRight(0.5);
            }
        ];
    }
}
