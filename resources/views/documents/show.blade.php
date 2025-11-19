@extends('layouts.app')

@section('title', $document->title)

@section('content')
    @livewire('documents.document-detail', ['document' => $document])
@endsection
