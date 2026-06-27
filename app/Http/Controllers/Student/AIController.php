<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\DocumentParser;

class AIController extends Controller
{
    public function process(Document $document)
    {
        $parser = new DocumentParser();

        $content = $parser->parse($document);

        $document->update([

            'content' => $content,

            'status' => 'completed'

        ]);

        return back()->with(
            'success',
            'Document processed successfully.'
        );
    }
}