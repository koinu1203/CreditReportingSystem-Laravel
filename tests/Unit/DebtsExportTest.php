<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Exports\DebtsExport;
use Illuminate\Support\Collection;

class DebtsExportTest extends TestCase
{
    /** @test */
    public function it_has_correct_headings()
    {
        $debts = collect([]);
        $export = new DebtsExport($debts);

        $headings = $export->headings();

        $this->assertIsArray($headings);
        $this->assertCount(14, $headings);
        $this->assertEquals('ID', $headings[0]);
        $this->assertEquals('Nombre Completo', $headings[1]);
        $this->assertEquals('Documento', $headings[2]);
        $this->assertEquals('Email', $headings[3]);
        $this->assertEquals('Compañía', $headings[5]);
        $this->assertEquals('Tipo de Deuda', $headings[6]);
    }

    /** @test */
    public function it_maps_debt_data_correctly()
    {
        $debt = (object) [
            'id' => 1,
            'full_name' => 'Juan Pérez',
            'document' => '12345678',
            'email' => 'juan@example.com',
            'phone' => '999999999',
            'company' => 'Banco Ejemplo',
            'debt_type' => 'Tarjeta de Credito',
            'situation' => '',
            'expiration_days' => '',
            'entity_type' => 'Financiera',
            'total_amount' => 2500.00,
            'total_line' => 5000.00,
            'used_line' => 2500.00,
            'report_created_at' => '2026-01-22 10:00:00',
        ];

        $debts = collect([$debt]);
        $export = new DebtsExport($debts);

        $mapped = $export->map($debt);

        $this->assertIsArray($mapped);
        $this->assertCount(14, $mapped);
        $this->assertEquals(1, $mapped[0]);
        $this->assertEquals('Juan Pérez', $mapped[1]);
        $this->assertEquals('12345678', $mapped[2]);
        $this->assertEquals('Banco Ejemplo', $mapped[5]);
        $this->assertEquals('Tarjeta de Credito', $mapped[6]);
    }

    /** @test */
    public function it_handles_empty_collection()
    {
        $debts = collect([]);
        $export = new DebtsExport($debts);

        $collection = $export->collection();

        $this->assertInstanceOf(Collection::class, $collection);
        $this->assertCount(0, $collection);
    }

    /** @test */
    public function it_handles_multiple_debts()
    {
        $debts = collect([
            (object) [
                'id' => 1,
                'full_name' => 'Juan Pérez',
                'document' => '12345678',
                'email' => 'juan@example.com',
                'phone' => '999999999',
                'company' => 'Banco Ejemplo',
                'debt_type' => 'Tarjeta de Credito',
                'situation' => '',
                'expiration_days' => '',
                'entity_type' => 'Financiera',
                'total_amount' => 2500.00,
                'total_line' => 5000.00,
                'used_line' => 2500.00,
                'report_created_at' => '2026-01-22 10:00:00',
            ],
            (object) [
                'id' => 2,
                'full_name' => 'María López',
                'document' => '87654321',
                'email' => 'maria@example.com',
                'phone' => '888888888',
                'company' => 'Entidad Comercial',
                'debt_type' => 'Otra Deuda',
                'situation' => '',
                'expiration_days' => 30,
                'entity_type' => 'comercial',
                'total_amount' => 1500.00,
                'total_line' => '',
                'used_line' => '',
                'report_created_at' => '2026-01-22 11:00:00',
            ],
        ]);

        $export = new DebtsExport($debts);
        $collection = $export->collection();

        $this->assertCount(2, $collection);
    }
}
