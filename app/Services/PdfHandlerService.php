<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Exception\ProcessFailedException;

class PdfHandlerService
{
    /**
     * Cache discovered binary path for the request lifecycle.
     */
    protected static ?string $cachedBinaryPath = null;

    /**
     * Resolve the absolute path to the QPDF executable on the system.
     * Supports environment configuration, system PATH discovery, and local bundled fallbacks.
     *
     * @return string|null Absolute path to qpdf binary, or null if not found.
     */
    public static function getBinaryPath(): ?string
    {
        if (static::$cachedBinaryPath !== null) {
            return static::$cachedBinaryPath;
        }

        $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';

        // 1. Check explicitly configured path from config/services.php or .env
        $configuredPath = config('services.qpdf.binary') ?? env('QPDF_BINARY') ?? env('QPDF_PATH');
        if (!empty($configuredPath)) {
            // Support relative paths from base_path or storage_path
            $resolvedPath = $configuredPath;
            if (!file_exists($resolvedPath)) {
                if (file_exists(base_path($configuredPath))) {
                    $resolvedPath = base_path($configuredPath);
                } elseif (file_exists(storage_path($configuredPath))) {
                    $resolvedPath = storage_path($configuredPath);
                }
            }

            if (file_exists($resolvedPath) && ($isWindows || is_executable($resolvedPath))) {
                return static::$cachedBinaryPath = $resolvedPath;
            }
        }

        // 2. Discover from system PATH using Symfony ExecutableFinder (works on Linux, macOS, and Windows)
        $finder = new ExecutableFinder();
        $systemBinary = $finder->find('qpdf');
        if (!empty($systemBinary) && file_exists($systemBinary)) {
            return static::$cachedBinaryPath = $systemBinary;
        }

        // 3. Fallback to common OS-specific locations
        if ($isWindows) {
            $windowsCandidates = [
                storage_path('qpdf/qpdf-11.9.1-mingw64/bin/qpdf.exe'),
                storage_path('bin/qpdf.exe'),
                base_path('bin/qpdf.exe'),
                'C:\\Program Files\\qpdf\\bin\\qpdf.exe',
                'C:\\Program Files (x86)\\qpdf\\bin\\qpdf.exe',
            ];

            foreach ($windowsCandidates as $candidate) {
                if (file_exists($candidate)) {
                    return static::$cachedBinaryPath = $candidate;
                }
            }
        } else {
            $unixCandidates = [
                '/usr/bin/qpdf',
                '/usr/local/bin/qpdf',
                '/snap/bin/qpdf',
                '/opt/homebrew/bin/qpdf',
                storage_path('bin/qpdf'),
                base_path('bin/qpdf'),
            ];

            foreach ($unixCandidates as $candidate) {
                if (file_exists($candidate) && is_executable($candidate)) {
                    return static::$cachedBinaryPath = $candidate;
                }
            }
        }

        return null;
    }

    /**
     * Check if QPDF is available and executable.
     */
    public static function isAvailable(): bool
    {
        return static::getBinaryPath() !== null;
    }

    /**
     * Retrieve the QPDF version string if available.
     */
    public static function getVersion(): ?string
    {
        $binary = static::getBinaryPath();
        if (!$binary) {
            return null;
        }

        try {
            $process = new Process([$binary, '--version']);
            $process->setTimeout(10);
            $process->mustRun();
            return trim(explode("\n", $process->getOutput())[0] ?? 'Unknown');
        } catch (\Throwable $e) {
            Log::warning('Failed to query QPDF version', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Ensure a PDF is readable by FPDI. If the file is encrypted or uses unsupported compression,
     * attempt to decrypt/normalize it using the "qpdf" command line tool.
     *
     * @param string $originalPath Absolute path to the uploaded PDF.
     * @return string Path to a (potentially) decrypted PDF that can be processed.
     */
    public static function preparePdf(string $originalPath): string
    {
        if (!file_exists($originalPath)) {
            Log::warning('PdfHandlerService: original PDF does not exist', ['path' => $originalPath]);
            return $originalPath;
        }

        $qpdfBinary = static::getBinaryPath();

        if (!$qpdfBinary) {
            Log::warning('QPDF binary not found on system; skipping PDF decryption. Run "php artisan qpdf:status" to diagnose.', [
                'file' => $originalPath,
                'os'   => PHP_OS,
            ]);
            return $originalPath;
        }

        $decryptedPath = preg_replace('/\.pdf$/i', '_decrypted.pdf', $originalPath);
        if ($decryptedPath === $originalPath) {
            $decryptedPath .= '.decrypted.pdf';
        }

        // Build the qpdf command: qpdf --decrypt <input> <output>
        $process = new Process([$qpdfBinary, '--decrypt', $originalPath, $decryptedPath]);
        $process->setTimeout(60); // 60s timeout for large PDF documents

        try {
            $process->mustRun();

            // Validate that the decrypted output file exists and has size
            if (file_exists($decryptedPath) && filesize($decryptedPath) > 0) {
                Log::info('PDF decrypted/normalized successfully using QPDF', [
                    'original'  => $originalPath,
                    'decrypted' => $decryptedPath,
                    'binary'    => $qpdfBinary,
                ]);
                return $decryptedPath;
            }

            return $originalPath;
        } catch (ProcessFailedException $ex) {
            Log::error('Failed to decrypt PDF with QPDF', [
                'exception' => $ex->getMessage(),
                'original'  => $originalPath,
                'binary'    => $qpdfBinary,
            ]);
            return $originalPath;
        } catch (\Throwable $ex) {
            Log::error('Unexpected error while running QPDF', [
                'exception' => $ex->getMessage(),
                'original'  => $originalPath,
            ]);
            return $originalPath;
        }
    }
}

