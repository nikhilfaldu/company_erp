<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class SalaryReportExport implements FromCollection, WithHeadings, WithMapping, WithEvents, WithStyles
{
    use Exportable;

    protected $item;

    public function __construct($item)
    {
        $this->item = $item;
    }

    public function collection()
    {
        return collect($this->item);
    }

    public function headings(): array
    {
        return [
            'Debit Account Number',
            'Transaction Amount',
            'Transaction Currency',
            'Beneficiary Account Number',
            'Transaction Date',
            'Customer Reference Number',
            'Beneficiary Code',
            'Beneficiary Name',
        ];
    }

    public function map($row): array
    {
        return [
            $row['Debit Account Number'],      
            $row['Transaction Amount'],
            $row['Transaction Currency'],
            $row['Beneficiary Account Number'],
            $row['Transaction Date'],
            $row['Customer Reference Number'],
            $row['Beneficiary Code'],
            $row['Beneficiary Name'],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $highestRow = $sheet->getHighestRow();
                for ($row = 2; $row <= $highestRow; $row++) {
                    $cell = $sheet->getCell("A{$row}");
                    $cell->setValueExplicit($cell->getValue(), DataType::TYPE_STRING);
                }

                for ($row = 2; $row <= $highestRow; $row++) {
                    $cell = $sheet->getCell("D{$row}");
                    $cell->setValueExplicit($cell->getValue(), DataType::TYPE_STRING);
                }
            }
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
