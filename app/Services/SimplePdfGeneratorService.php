<?php

namespace App\Services;

use setasign\Fpdi\Fpdi; // optional if using FPDI, but for simple generation we can use FPDF directly
use FPDF;
use Illuminate\Support\Facades\Log;

class SimplePdfGeneratorService
{
    /**
     * Generate a simple PDF with a title and body text.
     *
     * @param string $title  The title to appear at the top of the PDF.
     * @param string $body   The main description/content.
     * @return string        Absolute path to the generated PDF file.
     */
    public static function generate(string $title, string $body): string
    {
        // Create a new FPDF instance (A4, portrait, mm)
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        // Title centered
        $pdf->Cell(0, 10, $title, 0, 1, 'C');
        $pdf->Ln(5);
        // Body text
        $pdf->SetFont('Arial', '', 12);
        // Split body into lines that fit the page width
        $lines = $pdf->WordWrap($body, 190);
        foreach ($lines as $line) {
            $pdf->Cell(0, 6, $line, 0, 1);
        }
        // Determine storage path
        $fileName = 'description_' . time() . '.pdf';
        $storagePath = storage_path('app/public/pdfs');
        if (!file_exists($storagePath)) {
            mkdir($storagePath, 0755, true);
        }
        $fullPath = $storagePath . DIRECTORY_SEPARATOR . $fileName;
        $pdf->Output('F', $fullPath);
        Log::info('Simple PDF generated', ['path' => $fullPath]);
        return $fullPath;
    }
}
