<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentList extends Component
{
    use WithPagination;

    public $search = '';
    public $filterOperator = '';
    public $filterType = '';
    public $filterDateFrom = '';
    public $filterDateTo = '';
    public $sortBy = 'updated_at';
    public $sortDirection = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterOperator' => ['except' => ''],
        'filterType' => ['except' => ''],
        'sortBy' => ['except' => 'updated_at'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortByColumn($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterOperator = '';
        $this->filterType = '';
        $this->filterDateFrom = '';
        $this->filterDateTo = '';
        $this->resetPage();
    }

    public function render()
    {
        $query = Document::with(['creator', 'latestRevision']);

        // Operator can only see their own documents
        if (auth()->user()->isOperator()) {
            $query->where('created_by', auth()->id());
        }

        // Apply filters
        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterOperator) {
            $query->where('created_by', $this->filterOperator);
        }

        if ($this->filterType) {
            $query->where('document_type', $this->filterType);
        }

        if ($this->filterDateFrom) {
            $query->whereDate('created_at', '>=', $this->filterDateFrom);
        }

        if ($this->filterDateTo) {
            $query->whereDate('created_at', '<=', $this->filterDateTo);
        }

        // Apply sorting
        $query->orderBy($this->sortBy, $this->sortDirection);

        $documents = $query->paginate(10);

        // Get operators for filter
        $operators = User::whereHas('role', function($q) {
            $q->where('slug', 'operator');
        })->get();

        // Get document types
        $documentTypes = Document::select('document_type')
            ->distinct()
            ->whereNotNull('document_type')
            ->pluck('document_type');

        return view('livewire.documents.document-list', [
            'documents' => $documents,
            'operators' => $operators,
            'documentTypes' => $documentTypes,
        ]);
    }
}
