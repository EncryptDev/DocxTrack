<?php

// app/Http/Controllers/DocumentController.php
namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentRevision;
use App\Services\DocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        return view('documents.index');
    }

    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    public function upload()
    {
        $this->authorize('create', Document::class);
        return view('documents.upload');
    }

    public function update(Document $document)
    {
        $this->authorize('update', $document);
        return view('documents.update', compact('document'));
    }

    public function download(DocumentRevision $revision, DocumentService $service)
    {
        $fileData = $service->downloadRevision($revision);
        return response()->download($fileData['path'], $fileData['name']);
    }
}
