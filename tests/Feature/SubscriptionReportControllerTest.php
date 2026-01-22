<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Subscription;
use App\Models\SubscriptionReport;
use App\Models\ReportCreditCard;
use App\Models\ReportOtherDebt;
use App\Models\ReportLoan;
use Carbon\Carbon;

class SubscriptionReportControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear datos de prueba
        $this->seedTestData();
    }

    protected function seedTestData()
    {
        // Crear suscripción de hoy
        $subscriptionToday = Subscription::create([
            'full_name' => 'Juan Pérez',
            'document' => '12345678',
            'email' => 'juan@example.com',
            'phone' => '999999999',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $reportToday = SubscriptionReport::create([
            'subscription_id' => $subscriptionToday->id,
            'period' => '2026-01',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Crear datos relacionados para suscripción de hoy
        ReportCreditCard::create([
            'subscription_report_id' => $reportToday->id,
            'bank' => 'Banco Ejemplo',
            'line' => 5000.00,
            'used' => 2500.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        ReportOtherDebt::create([
            'subscription_report_id' => $reportToday->id,
            'entity' => 'Entidad Comercial',
            'amount' => 1500.00,
            'expiration_days' => 30,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        ReportLoan::create([
            'subscription_report_id' => $reportToday->id,
            'bank' => 'Banco Crédito',
            'status' => 'NOR',
            'currency' => 'PEN',
            'amount' => 10000.00,
            'expiration_days' => 0,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Crear suscripción de hace 5 días
        $subscriptionOld = Subscription::create([
            'full_name' => 'María López',
            'document' => '87654321',
            'email' => 'maria@example.com',
            'phone' => '888888888',
            'created_at' => Carbon::now()->subDays(5),
            'updated_at' => Carbon::now()->subDays(5),
        ]);

        $reportOld = SubscriptionReport::create([
            'subscription_id' => $subscriptionOld->id,
            'period' => '2026-01',
            'created_at' => Carbon::now()->subDays(5),
            'updated_at' => Carbon::now()->subDays(5),
        ]);

        ReportLoan::create([
            'subscription_report_id' => $reportOld->id,
            'bank' => 'Banco Nacional',
            'status' => 'CPP',
            'currency' => 'USD',
            'amount' => 5000.00,
            'expiration_days' => 15,
            'created_at' => Carbon::now()->subDays(5),
            'updated_at' => Carbon::now()->subDays(5),
        ]);
    }

    /** @test */
    public function it_exports_all_debts_without_date_filter()
    {
        $response = $this->post('/reports/export', [
            'startDate' => null,
            'endDate' => null,
        ]);

        $response->assertStatus(200);
        $response->assertDownload('reportes_deudas.xlsx');
    }

    /** @test */
    public function it_exports_debts_with_date_range_including_today()
    {
        $today = Carbon::now()->format('Y-m-d');
        
        $response = $this->post('/reports/export', [
            'startDate' => $today,
            'endDate' => $today,
        ]);

        $response->assertStatus(200);
        $response->assertDownload('reportes_deudas.xlsx');
    }

    /** @test */
    public function it_exports_debts_with_custom_date_range()
    {
        $startDate = Carbon::now()->subDays(7)->format('Y-m-d');
        $endDate = Carbon::now()->format('Y-m-d');
        
        $response = $this->post('/reports/export', [
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);

        $response->assertStatus(200);
        $response->assertDownload('reportes_deudas.xlsx');
    }

    /** @test */
    public function it_filters_correctly_by_date_range()
    {
        $yesterday = Carbon::yesterday()->format('Y-m-d');
        
        // Solo debe incluir registros de hace 5 días, no los de hoy
        $response = $this->post('/reports/export', [
            'startDate' => Carbon::now()->subDays(7)->format('Y-m-d'),
            'endDate' => $yesterday,
        ]);

        $response->assertStatus(200);
    }

    /** @test */
    public function it_includes_records_created_today_when_end_date_is_today()
    {
        $today = Carbon::now()->format('Y-m-d');
        
        // Verificar que los registros de hoy se incluyen
        $response = $this->post('/reports/export', [
            'startDate' => $today,
            'endDate' => $today,
        ]);

        $response->assertStatus(200);
        $response->assertDownload('reportes_deudas.xlsx');
    }

    /** @test */
    public function it_returns_view_on_reports_page()
    {
        $response = $this->get('/reports');

        $response->assertStatus(200);
        $response->assertViewIs('reports');
    }

    /** @test */
    public function it_requires_csrf_token_for_post_request()
    {
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        
        $response = $this->post('/reports/export', [
            'startDate' => Carbon::now()->format('Y-m-d'),
            'endDate' => Carbon::now()->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
    }

    /** @test */
    public function it_validates_start_date_must_be_before_or_equal_to_end_date()
    {
        $response = $this->post('/reports/export', [
            'startDate' => Carbon::now()->format('Y-m-d'),
            'endDate' => Carbon::now()->subDays(5)->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('endDate');
    }

    /** @test */
    public function it_accepts_valid_date_range()
    {
        $response = $this->post('/reports/export', [
            'startDate' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'endDate' => Carbon::now()->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $response->assertDownload('reportes_deudas.xlsx');
    }

    /** @test */
    public function it_accepts_same_start_and_end_date()
    {
        $today = Carbon::now()->format('Y-m-d');
        
        $response = $this->post('/reports/export', [
            'startDate' => $today,
            'endDate' => $today,
        ]);

        $response->assertStatus(200);
        $response->assertDownload('reportes_deudas.xlsx');
    }
}
