<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\IOFactory;
use RuntimeException;

class ResumeParserService
{
    /**
     * Extract plain text from PDF or DOCX file.
     */
    public function extract(string $filePath, string $fileType): string
    {
        return match ($fileType) {
            'pdf'  => $this->extractFromPdf($filePath),
            'docx' => $this->extractFromDocx($filePath),
            default => throw new RuntimeException("Unsupported file type: {$fileType}"),
        };
    }

    private function extractFromPdf(string $filePath): string
    {
        $parser   = new PdfParser();
        $pdf      = $parser->parseFile($filePath);
        $raw      = $pdf->getText();

        return $this->cleanText($raw);
    }

    private function extractFromDocx(string $filePath): string
    {
        $phpWord  = IOFactory::load($filePath);
        $sections = $phpWord->getSections();
        $text     = '';

        foreach ($sections as $section) {
            foreach ($section->getElements() as $element) {
                if (method_exists($element, 'getText')) {
                    $text .= $element->getText() . "\n";
                } elseif (method_exists($element, 'getElements')) {
                    foreach ($element->getElements() as $child) {
                        if (method_exists($child, 'getText')) {
                            $text .= $child->getText() . ' ';
                        }
                    }
                    $text .= "\n";
                }
            }
        }

        return $this->cleanText($text);
    }

    private function cleanText(string $text): string
    {
        // Remove 4-byte emoji/surrogate pairs that cause MySQL utf8 issues
        $text = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $text);

        // Remove non-printable control characters (except newlines/tabs)
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $text);

        // Normalize whitespace
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        return trim($text);
    }
}
