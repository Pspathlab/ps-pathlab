<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\PdfHandlerService;

class QpdfServiceTest extends TestCase
{
    public function test_qpdf_binary_is_detected(): void
    {
        $binary = PdfHandlerService::getBinaryPath();
        $this->assertNotNull($binary, 'QPDF binary should be resolved.');
        $this->assertFileExists($binary);
    }

    public function test_qpdf_is_available_and_reports_version(): void
    {
        $this->assertTrue(PdfHandlerService::isAvailable());
        $version = PdfHandlerService::getVersion();
        $this->assertNotNull($version);
        $this->assertStringContainsString('qpdf', strtolower($version));
    }

    public function test_qpdf_status_command_executes_successfully(): void
    {
        $this->artisan('qpdf:status')
            ->expectsOutputToContain('SUCCESS: QPDF is installed and functioning properly')
            ->assertSuccessful();
    }

    public function test_prepare_pdf_decrypts_and_normalizes_file(): void
    {
        $tmpDir = storage_path('app/tmp');
        if (!is_dir($tmpDir)) {
            @mkdir($tmpDir, 0755, true);
        }

        $testPdfPath = $tmpDir . DIRECTORY_SEPARATOR . 'test_source_' . uniqid() . '.pdf';

        // Minimal valid PDF structure
        $content = "%PDF-1.4\n" .
            "1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n" .
            "2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj\n" .
            "3 0 obj<</Type/Page/MediaBox[0 0 612 792]/Parent 2 0 R/Resources<<>>>>endobj\n" .
            "xref\n0 4\n0000000000 65535 f \n0000000009 00000 n \n0000000052 00000 n \n0000000101 00000 n \n" .
            "trailer<</Size 4/Root 1 0 R>>\nstartxref\n178\n%%EOF\n";

        file_put_contents($testPdfPath, $content);

        $resultPath = PdfHandlerService::preparePdf($testPdfPath);

        $this->assertFileExists($resultPath);
        $this->assertGreaterThan(0, filesize($resultPath));

        // Cleanup
        @unlink($testPdfPath);
        if ($resultPath !== $testPdfPath && file_exists($resultPath)) {
            @unlink($resultPath);
        }
    }
}
