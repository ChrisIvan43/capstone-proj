<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use PhpOffice\PhpWord\IOFactory;

class DocumentParser
{
    public function parse($document)
    {
        $path = storage_path('app/public/'.$document->path);

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {

            'pdf' => $this->parsePDF($path),

            'docx' => $this->parseDOCX($path),

            'txt' => $this->parseTXT($path),

            default => 'Unsupported file format.'

        };
    }

    private function parsePDF($path)
    {
        $parser = new Parser();

        $pdf = $parser->parseFile($path);

        return $pdf->getText();
    }

    private function parseDOCX($path)
    {
        $phpWord = IOFactory::load($path);

        $text = '';

        foreach ($phpWord->getSections() as $section) {

            foreach ($section->getElements() as $element) {

                if(method_exists($element,'getText')){

                    $text .= $element->getText()."\n";

                }

            }

        }

        return $text;
    }

    private function parseTXT($path)
    {
        return file_get_contents($path);
    }

}