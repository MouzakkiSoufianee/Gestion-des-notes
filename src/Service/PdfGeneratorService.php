<?php

namespace App\Service;

use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Response;

/**
 * PdfGeneratorService
 * 
 * Generates PDF files from HTML content using Dompdf
 */
class PdfGeneratorService
{
    /**
     * Generate PDF from HTML content
     */
    public function generatePdfResponse(string $html, string $filename): Response
    {
        $options = new Options();
        $options->set([
            'isPhpEnabled' => true,
            'isRemoteEnabled' => true,
        ]);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->render();

        $pdfContent = $dompdf->output();

        $response = new Response($pdfContent);
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');

        return $response;
    }
}
