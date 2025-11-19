<div>
    <div class="mb-6">
        <a href="{{ route('documents.show', $document) }}" class="text-blue-600 hover:text-blue-800">
            ← Back to Document
        </a>
    </div>

    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Update Document</h1>
        <p class="text-gray-600 mb-6">Current version: v{{ $document->current_version }}</p>

        <form wire:submit.prevent="submit" class="bg-white rounded-lg shadow p-6">
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" wire:model="title"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror">
                    @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea wire:model="description" rows="4"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"></textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Document Type</label>
                    <input type="text" wire:model="document_type"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('document_type') border-red-500 @enderror">
                    @error('document_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tags (comma-separated)</label>
                    <input type="text" wire:model="tags"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="border-t pt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Upload New Version</h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            New File <span class="text-red-500">*</span>
                        </label>
                        <input type="file" wire:model="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('file') border-red-500 @enderror">
                        <p class="mt-1 text-sm text-gray-500">Supported formats: PDF, DOC, DOCX, JPG, PNG (Max: 10MB)</p>
                        @error('file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

                        @if($file)
                        <div class="mt-2 text-sm text-green-600">
                            File selected: {{ $file->getClientOriginalName() }}
                        </div>
                        @endif
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Revision Notes <span class="text-red-500">*</span>
                        </label>
                        <textarea wire:model="revision_notes" rows="3" placeholder="Describe what changed in this version..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('revision_notes') border-red-500 @enderror"></textarea>
                        @error('revision_notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <a href="{{ route('documents.show', $document) }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Update Document
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
