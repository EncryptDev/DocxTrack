<div>
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('documents.index') }}" class="text-blue-600 hover:text-blue-800">
            ← Back to Documents
        </a>
        @if(auth()->user()->isOperator() && $document->created_by === auth()->id())
        <a href="{{ route('documents.update', $document) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
            Upload New Version
        </a>
        @endif
    </div>

    <!-- Document Info -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $document->title }}</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Description</h3>
                <p class="text-gray-900">{{ $document->description ?: 'No description provided' }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Document Type</h3>
                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                    {{ strtoupper($document->document_type ?? 'N/A') }}
                </span>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Created By</h3>
                <p class="text-gray-900">{{ $document->creator->name }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Current Version</h3>
                <p class="text-gray-900 font-semibold text-lg">v{{ $document->current_version }}</p>
            </div>

            @if($document->tags && count($document->tags) > 0)
            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-2">Tags</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($document->tags as $tag)
                    <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-sm">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <div>
                <h3 class="text-sm font-medium text-gray-500 mb-1">Created At</h3>
                <p class="text-gray-900">{{ $document->created_at->format('F d, Y H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- Revision History -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-semibold text-gray-900">Revision History</h2>
        </div>

        <div class="divide-y divide-gray-200">
            @foreach($document->revisions as $revision)
            <div class="px-6 py-4 hover:bg-gray-50">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <span class="text-lg font-semibold text-gray-900">
                                Version {{ $revision->version_number }}
                            </span>
                            @if($revision->version_number === $document->current_version)
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded">
                                CURRENT
                            </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500">File:</span>
                                <span class="text-gray-900 font-medium">{{ $revision->file_name }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Size:</span>
                                <span class="text-gray-900">{{ $revision->file_size_human }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Uploaded by:</span>
                                <span class="text-gray-900">{{ $revision->uploader->name }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Uploaded at:</span>
                                <span class="text-gray-900">{{ $revision->created_at->format('M d, Y H:i') }}</span>
                            </div>
                        </div>

                        @if($revision->revision_notes)
                        <div class="mt-3">
                            <span class="text-sm text-gray-500">Notes:</span>
                            <p class="text-sm text-gray-900 mt-1 bg-gray-50 p-3 rounded">
                                {{ $revision->revision_notes }}
                            </p>
                        </div>
                        @endif
                    </div>

                    <div class="ml-4">
                        <a href="{{ $revision->getDownloadUrl() }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
