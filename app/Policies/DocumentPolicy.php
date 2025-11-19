<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view documents
    }

    public function view(User $user, Document $document): bool
    {
        // Operators can only view their own documents
        if ($user->isOperator()) {
            return $document->created_by === $user->id;
        }
        // Viewers and Admins can view all documents
        return true;
    }

    public function create(User $user): bool
    {
        // Only operators and admins can create documents
        return $user->isOperator() || $user->isAdmin();
    }

    public function update(User $user, Document $document): bool
    {
        // Only the document creator (operator) or admin can update
        if ($user->isAdmin()) {
            return true;
        }
        return $user->isOperator() && $document->created_by === $user->id;
    }

    public function delete(User $user, Document $document): bool
    {
        // Only admins can delete documents
        return $user->isAdmin();
    }
}
