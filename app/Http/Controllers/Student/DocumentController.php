<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display all documents of the logged-in student.
     */
    public function index()
    {
          $documents = Document::where('user_id', auth()->id())
                    ->latest()
                    ->get();

        return view('student.documents.index', compact('documents'));
    }

    /**
     * Show upload page.
     */
    public function create()
    {
        return view('student.documents.upload');
    }

    /**
     * Store uploaded document.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Download document.
     */
    public function download(Document $document)
    {
        //
    }

    /**
     * Delete document.
     */
    public function destroy(Document $document)
    {
        //
    }
}