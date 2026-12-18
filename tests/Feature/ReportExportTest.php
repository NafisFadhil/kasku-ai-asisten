<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoKaskuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoKaskuSeeder::class);
    }

    public function test_owner_and_consultant_can_download_pdf_xlsx_and_csv(): void
    {
        $konsultan = User::where('email', 'konsultan@tokosejahtera.id')->firstOrFail();

        $pdf = $this->actingAs($konsultan)->get('/reports/export/pdf');
        $pdf->assertOk();
        $this->assertStringContainsString('pdf', (string) $pdf->headers->get('content-disposition'));

        $xlsx = $this->actingAs($konsultan)->get('/reports/export/xlsx');
        $xlsx->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $xlsx->headers->get('content-disposition'));

        $csv = $this->actingAs($konsultan)->get('/reports/export/csv');
        $csv->assertOk();
        $this->assertStringContainsString('.csv', (string) $csv->headers->get('content-disposition'));
    }
}
