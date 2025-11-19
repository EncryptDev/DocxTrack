@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @if(auth()->user()->isOperator() || auth()->user()->isAdmin())
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    My Documents
                                </dt>
                                <dd class="text-3xl font-semibold text-gray-900">
                                    {{ auth()->user()->documents()->count() }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Total Documents
                                </dt>
                                <dd class="text-3xl font-semibold text-gray-900">
                                    {{ \App\Models\Document::count() }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Total Users
                                </dt>
                                <dd class="text-3xl font-semibold text-gray-900">
                                    {{ \App\Models\User::count() }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="mt-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @if(auth()->user()->isOperator())
                <a href="{{ route('documents.upload') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded text-center">
                    Upload Document
                </a>
                @endif
                <a href="{{ route('documents.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-4 rounded text-center">
                    View All Documents
                </a>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.users') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-4 rounded text-center">
                    Manage Users
                </a>
                <a href="{{ route('admin.logs') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded text-center">
                    View Audit Logs
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
