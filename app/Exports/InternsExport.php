<?php

namespace App\Exports;

use App\Models\Intern;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class InternsExport implements FromCollection, WithHeadings, WithStyles, WithMapping, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */

    public function collection()
    {
        return Intern::with('department')->get();
    }

    public function headings(): array
    {
        return [
            'Id',
            'Nome Completo',
            'Departamento',
            'Tipo de Estágio',
            'Nacionalidade',
            'Endereço',
            'Contacto',
            'Instituição de Origem',
            'Email',
            'Gênero',
            'BI',
            'Início do Estágio',
            'Fim do Estágio',
            'Data de Nascimento',
        ];
    }

    public function map($intern): array
    {
        return [
            $intern->id,
            $intern->name,
            $intern->department->title ?? '-',
            $intern->internshipType,
            $intern->nationality ?? '-',
            $intern->address ?? '-',
            $intern->mobile ?? '-',
            $intern->institution ?? '-',
            $intern->email ?? '-',
            $intern->gender ?? '-',
            $intern->bi ?? '-',
            $intern->internshipStart ?? '-',
            $intern->internshipEnd ?? '-',
            $intern->birth_date ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Cabeçalho (linha 1)
        $sheet->getStyle("A1:N1")->applyFromArray([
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

        $sheet->getStyle("A2:N{$lastRow}")->applyFromArray([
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
        $sheet->getStyle("A2:N{$lastRow}")
            ->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER);

        // Centralizar algumas colunas específicas
        $sheet->getStyle("A2:N{$lastRow}") // Id
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        return [];
    }
}
