<?php
namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BarangExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping, 
    ShouldAutoSize, 
    WithStyles,
    WithColumnFormatting,
    WithEvents
{
    protected $request;
    protected $sorted;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $data = Barang::with('kategori')
            ->when($this->request->search, fn($q) =>
                $q->where('nama_barang', 'like', '%'.$this->request->search.'%')
            )
            ->when($this->request->kategori, fn($q) =>
                $q->where('id_kategori', $this->request->kategori)
            )
            ->get();

        // √ Sorting berdasarkan substring (mulai digit ke 7)
        $this->sorted = $data->sortBy(function ($item) {
            return substr(strval($item->kode_barang), 6);
        });

        return $this->sorted->values(); // reset index
    }

    public function headings(): array
    {
        return [
            ['Kode Barang', '', 'Nama Barang', 'Kategori', 'Stock'],
            ['Kode 1', 'Kode 2', 'Nama Barang', 'Kategori', 'Stock'],
        ];
    }

    public function map($row): array
    {
        $kode = strval($row->kode_barang);

        return [
            substr($kode, 0, 6),
            substr($kode, 6),
            $row->nama_barang,
            $row->kategori?->nama_kategori ?? '-',
            $row->stock,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        foreach ([1, 2] as $row) {
            $sheet->getStyle("A$row:E$row")->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical'   => 'center'
                ]
            ]);
        }
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
            'B' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {

                // Merge multi kolom
                $merges = ['A1:B1', 'C1:C2', 'D1:D2', 'E1:E2'];
                foreach ($merges as $range) {
                    $event->sheet->mergeCells($range);
                }

                // Set alignment center
                foreach (['A1:B1','C1:C2','D1:D2','E1:E2'] as $range) {
                    $event->sheet->getStyle($range)->getAlignment()->setHorizontal('center');
                    $event->sheet->getStyle($range)->getAlignment()->setVertical('center');
                }

                // Set row height
                $event->sheet->getRowDimension(1)->setRowHeight(28);
                $event->sheet->getRowDimension(2)->setRowHeight(23);
            }
        ];
    }
}
