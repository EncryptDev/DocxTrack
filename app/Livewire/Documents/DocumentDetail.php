<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use Livewire\Component;

class DocumentDetail extends Component
{
    public Document $document;

    public function mount(Document $document)
    {
        $this->document = $document->load(['creator', 'revisions.uploader']);
    }

    public function render()
    {
        return view('livewire.documents.document-detail');
    }
}
