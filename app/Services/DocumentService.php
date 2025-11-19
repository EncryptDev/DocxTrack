<?php
namespace App\Services;

use App\Models\Document;
use App\Models\DocumentRevision;
use App\Models\AuditLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    public function createDocument(array $data, UploadedFile $file): Document
    {
        $document = Document::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'document_type' => $data['document_type'] ?? $file->getClientOriginalExtension(),
            'tags' => $data['tags'] ?? [],
            'created_by' => auth()->id(),
            'current_version' => 1,
        ]);

        $this->createRevision($document, $file, $data['revision_notes'] ?? 'Initial upload', 1);

        AuditLog::log(
            'document_created',
            "Document '{$document->title}' created",
            'document',
            $document->id,
            ['document_id' => $document->id]
        );

        return $document->fresh();
    }

    public function updateDocument(Document $document, array $data, ?UploadedFile $file = null): Document
    {
        $document->update([
            'title' => $data['title'] ?? $document->title,
            'description' => $data['description'] ?? $document->description,
            'document_type' => $data['document_type'] ?? $document->document_type,
            'tags' => $data['tags'] ?? $document->tags,
        ]);

        if ($file) {
            $newVersion = $document->current_version + 1;
            $this->createRevision($document, $file, $data['revision_notes'] ?? 'Updated version', $newVersion);
            $document->update(['current_version' => $newVersion]);

            AuditLog::log(
                'document_updated',
                "Document '{$document->title}' updated to version {$newVersion}",
                'document',
                $document->id,
                ['document_id' => $document->id, 'version' => $newVersion]
            );
        }

        return $document->fresh();
    }

    protected function createRevision(Document $document, UploadedFile $file, string $notes, int $version): DocumentRevision
    {
        $fileName = $file->getClientOriginalName();
        $fileExtension = $file->getClientOriginalExtension();
        $uniqueName = Str::uuid() . '_v' . $version . '.' . $fileExtension;

        $path = $file->storeAs(
            'documents/' . $document->id,
            $uniqueName,
            'local'
        );

        return DocumentRevision::create([
            'document_id' => $document->id,
            'version_number' => $version,
            'file_name' => $fileName,
            'file_path' => $path,
            'file_type' => $fileExtension,
            'file_size' => $file->getSize(),
            'revision_notes' => $notes,
            'uploaded_by' => auth()->id(),
        ]);
    }

    public function deleteDocument(Document $document): bool
    {
        // Delete all physical files
        foreach ($document->revisions as $revision) {
            Storage::disk('local')->delete($revision->file_path);
        }

        AuditLog::log(
            'document_deleted',
            "Document '{$document->title}' deleted",
            'document',
            $document->id
        );

        return $document->delete();
    }

    public function downloadRevision(DocumentRevision $revision): array
    {
        AuditLog::log(
            'document_downloaded',
            "Document '{$revision->document->title}' version {$revision->version_number} downloaded",
            'document_revision',
            $revision->id,
            ['document_id' => $revision->document_id, 'version' => $revision->version_number]
        );

        return [
            'path' => Storage::disk('local')->path($revision->file_path),
            'name' => $revision->file_name,
            'type' => Storage::disk('local')->mimeType($revision->file_path),
        ];
    }
}
