<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DebtsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $debts;

    public function __construct($debts)
    {
        $this->debts = $debts;
    }

    public function collection()
    {
        return $this->debts;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre Completo',
            'Documento',
            'Email',
            'Teléfono',
            'Compañía',
            'Tipo de Deuda',
            'Situación',
            'Días de Expiración',
            'Tipo de Entidad',
            'Monto Total',
            'Línea Total',
            'Línea Usada',
            'Fecha de Reporte'
        ];
    }

    public function map($debt): array
    {
        return [
            $debt->id,
            $debt->full_name,
            $debt->document,
            $debt->email,
            $debt->phone,
            $debt->company,
            $debt->debt_type,
            $debt->situation,
            $debt->expiration_days,
            $debt->entity_type,
            $debt->total_amount,
            $debt->total_line,
            $debt->used_line,
            $debt->report_created_at
        ];
    }
}
