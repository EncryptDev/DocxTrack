<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Services\DocumentService;
use Livewire\Component;
use Livewire\WithFileUploads;

class DocumentUpdate extends Component
{
    use WithFileUploads;

    public Document $document;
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
        'revision_notes' => 'required|string',
    ];

    public function mount(Document $document)
    {
        $this->authorize('update', $document);

        $this->document = $document;
        $this->title = $document->title;
        $this->description = $document->description;
        $this->document_type = $document->document_type;
        $this->tags = is_array($document->tags) ? implode(', ', $document->tags) : '';
    }

    public function submit(DocumentService $service)
    {
        $this->validate();

        $tagsArray = $this->tags
            ? array_map('trim', explode(',', $this->tags))
            : [];

        $service->updateDocument($this->document, [
            'title' => $this->title,
            'description' => $this->description,
            'document_type' => $this->document_type,
            'tags' => $tagsArray,
            'revision_notes' => $this->revision_notes,
        ], $this->file);

        session()->flash('success', 'Document updated successfully!');
        return redirect()->route('documents.show', $this->document);
    }

    public function render()
    {
        return view('livewire.documents.document-update');
    }
}
