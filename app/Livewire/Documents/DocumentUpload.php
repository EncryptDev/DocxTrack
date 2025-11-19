<?php

namespace App\Livewire\Documents;

use App\Services\DocumentService;
use Livewire\Component;
use Livewire\WithFileUploads;

class DocumentUpload extends Component
{
    use WithFileUploads;

    public $title;
    public $description;
    public $document_type;
    public $tags = '';
    public $file;
    public $revision_notes;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'document_type' => 'nullable|string|max:50',
        'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        'revision_notes' => 'nullable|string',
    ];

    public function submit(DocumentService $service)
    {
        $this->validate();

        $tagsArray = $this->tags
            ? array_map('trim', explode(',', $this->tags))
            : [];

        $service->createDocument([
            'title' => $this->title,
            'description' => $this->description,
            'document_type' => $this->document_type ?: $this->file->getClientOriginalExtension(),
            'tags' => $tagsArray,
            'revision_notes' => $this->revision_notes ?: 'Initial upload',
        ], $this->file);

        session()->flash('success', 'Document uploaded successfully!');
        return redirect()->route('documents.index');
    }

    public function render()
    {
        return view('livewire.documents.document-upload');
    }
}
