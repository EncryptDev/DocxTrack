@extends('layouts.app')

@section('title', 'Update Document')

@section('content')
    @livewire('documents.document-update', ['document' => $document])
@endsection
