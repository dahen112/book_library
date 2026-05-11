@extends('layouts.app')

@section('title', 'Edit book — ' . config('app.name'))

@section('content')
    <div class="mb-4">
        <a href="{{ route('books.index') }}" class="btn btn-link ps-0">← Back to books</a>
        <h1 class="h3 fw-semibold">Edit book</h1>
        <p class="text-muted mb-0">Update the information for <strong>{{ $book->title }}</strong>.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="post" action="{{ route('books.update', $book) }}" novalidate>
                @csrf
                @method('PUT')
                @include('books._form', ['book' => $book])
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
