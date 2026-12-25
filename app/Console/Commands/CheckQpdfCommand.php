<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PdfHandlerService;
use Symfony\Component\Process\Process;

class CheckQpdfCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'qpdf:status {--test : Run an actual PDF decryption/normalization test}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check QPDF binary status, version, and execution capability for PDF processing';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('=== QPDF Diagnostic & Health Check ===');
        $this->newLine();

        $os = PHP_OS . ' (' . PHP_OS_FAMILY . ')';
        $this->line("<comment>Operating System:</comment> {$os}");

        $binary = PdfHandlerService::getBinaryPath();

        if (!$binary) {
            $this->error('❌ QPDF binary NOT FOUND on this system.');
            $this->newLine();
            $this->displayInstallationInstructions();
            return Command::FAILURE;
        }

        $this->line("<comment>Resolved Binary Path:</comment> <info>{$binary}</info>");
        $this->line("<comment>File Exists:</comment> " . (file_exists($binary) ? '<info>Yes</info>' : '<error>No</error>'));
        
        $isExecutable = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? file_exists($binary) : is_executable($binary);
        $this->line("<comment>Executable Permission:</comment> " . ($isExecutable ? '<info>Yes</info>' : '<error>No (Check file permissions: chmod +x)</error>'));

        // Version check
        $version = PdfHandlerService::getVersion();
        if ($version) {
            $this->line("<comment>Version:</comment> <info>{$version}</info>");
        } else {
            $this->warn('⚠️  Could not retrieve QPDF version string.');
        }

        $this->newLine();

        // Run functional test
        $this->info('Testing QPDF processing on a sample PDF...');
        $testResult = $this->runSamplePdfTest();

        if ($testResult) {
            $this->info('✅ SUCCESS: QPDF is installed and functioning properly on this environment!');
            return Command::SUCCESS;
        } else {
            $this->error('❌ FAILED: QPDF was detected, but failed to process the sample PDF.');
            return Command::FAILURE;
        }
    }

    /**
     * Run a test on a minimal generated PDF file.
     */
    protected function runSamplePdfTest(): bool
    {
        $tmpDir = storage_path('app/tmp');
        if (!is_dir($tmpDir)) {
            @mkdir($tmpDir, 0755, true);
        }

        $testPdfPath = $tmpDir . DIRECTORY_SEPARATOR . 'qpdf_health_check_' . uniqid() . '.pdf';

        // Minimal valid 1-page PDF
        $minimalPdfContent = "%PDF-1.4\n" .
            "1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n" .
            "2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj\n" .
            "3 0 obj<</Type/Page/MediaBox[0 0 612 792]/Parent 2 0 R/Resources<<>>>>endobj\n" .
            "xref\n0 4\n0000000000 65535 f \n0000000009 00000 n \n0000000052 00000 n \n0000000101 00000 n \n" .
            "trailer<</Size 4/Root 1 0 R>>\nstartxref\n178\n%%EOF\n";

        file_put_contents($testPdfPath, $minimalPdfContent);

        try {
            $decryptedPath = PdfHandlerService::preparePdf($testPdfPath);
            $success = ($decryptedPath !== $testPdfPath && file_exists($decryptedPath) && filesize($decryptedPath) > 0);

            // Clean up test files
            @unlink($testPdfPath);
            if (file_exists($decryptedPath)) {
                @unlink($decryptedPath);
            }

            return $success;
        } catch (\Throwable $e) {
            $this->error('Exception during test: ' . $e->getMessage());
            @unlink($testPdfPath);
            return false;
        }
    }

    /**
     * Display environment-specific installation commands.
     */
    protected function displayInstallationInstructions(): void
    {
        $this->warn('--- How to install QPDF for your environment ---');
        
        $family = strtolower(PHP_OS_FAMILY);
        if ($family === 'linux') {
            $this->line('For <comment>Ubuntu / Debian</comment>:');
            $this->line('  sudo apt-get update && sudo apt-get install -y qpdf');
            $this->newLine();
            $this->line('For <comment>CentOS / RHEL / Rocky / AlmaLinux</comment>:');
            $this->line('  sudo dnf install -y qpdf   (or: sudo yum install -y epel-release && sudo yum install -y qpdf)');
            $this->newLine();
            $this->line('For <comment>Alpine Linux (Docker)</comment>:');
            $this->line('  apk add --no-cache qpdf');
        } elseif ($family === 'darwin') {
            $this->line('For <comment>macOS (Homebrew)</comment>:');
            $this->line('  brew install qpdf');
        } else {
            $this->line('For <comment>Windows</comment>:');
            $this->line('  1. Download QPDF from https://github.com/qpdf/qpdf/releases');
            $this->line('  2. Extract to storage/qpdf/ or add to system PATH');
        }

        $this->newLine();
        $this->line('Alternatively, you can specify custom binary path in your <comment>.env</comment> file:');
        $this->line('  <info>QPDF_BINARY=/path/to/qpdf</info>');
    }
}
