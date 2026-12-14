<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class EmployeesExport implements FromCollection, WithHeadings, WithStyles, WithMapping, ShouldAutoSize
{
    public function __construct(private Builder $employees) {}

    /**
     * @return \Illuminate\Support\Collection
     */

    public function collection(): Enumerable
    {
        return $this->employees->with('position', 'department', 'course')->get();
    }

    public function headings(): array
    {
        return [
            'Id',
            'Processo',
            'Nome Completo',
            'Cargo',
            'Departamento',
            'Estado do Funcionário',
            'Nacionalidade',
            'Endereço',
            'Contacto',
            'Email',
            'Gênero',
            'BI',
            'Data de Nascimento',
            'Data de Admissão',
            'Nível Acadêmico',
            'Curso',
            'IBAN',
        ];
    }

    public function map($employee): array
    {
        $status = [
            'active' => 'Activo',
            'retired' => 'Reformado'
        ];

        return [
            $employee->id,
            $employee->processNumber ?? '-',
            $employee->name,
            $employee->position->name ?? '-',
            $employee->department->title ?? '-',
            $status[$employee->status] ?? $employee->status ?? '-',
            $employee->nationality ?? '-',
            $employee->address ?? '-',
            $employee->mobile ?? '-',
            $employee->email ?? '-',
            $employee->gender ?? '-',
            $employee->bi ?? '-',
            $employee->birth_date ?? '-',
            $employee->entry_date ?? '-',
            $employee->academicLevel ?? '-',
            $employee->course->name ?? '-',
            $employee->iban ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        // Cabeçalho (linha 1)
        $sheet->getStyle("A1:Q1")->applyFromArray([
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

        if ($lastRow > 1) {
            $sheet->getStyle("A2:Q{$lastRow}")->applyFromArray([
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
            $sheet->getStyle("A2:Q{$lastRow}")
                ->getAlignment()
                ->setVertical(Alignment::VERTICAL_CENTER);

            // Centralizar algumas colunas específicas
            $sheet->getStyle("A2:Q{$lastRow}") // Id
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        return [];
    }
}
