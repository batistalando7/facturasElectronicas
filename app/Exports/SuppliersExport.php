<?php

namespace App\Exports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SuppliersExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Supplier::all([
            'id',
            'name',
            'nif',
            'address',
            'email',
            'site',
        ]);
    }

    public function headings(): array
    {
        return [
            'Id',
            'Nome',
            'NIF',
            'Endereço',
            'Email',
            'Site'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Cabeçalho (linha 1)
        $sheet->getStyle("A1:F1")->applyFromArray([
            'font' => [
                'size' => 9,
                'name' => 'Bookman Old Style',
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_MEDIUM,
                ],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'D9D9D9',
                ],
            ],
        ]);

        // Bordas para toda a tabela
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle("A2:F{$lastRow}")->applyFromArray([
            'font' => [
                'size' => 9,
                'name' => 'Bookman Old Style',
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_DOTTED,
                ],
            ],
        ]);

        // Alinhamento vertical geral
        $sheet->getStyle("A2:F{$lastRow}")
            ->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER);

        // Centralizar algumas colunas específicas
        $sheet->getStyle("A2:F{$lastRow}") // Id
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        return [];
    }
}
