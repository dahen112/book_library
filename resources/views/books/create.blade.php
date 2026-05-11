@extends('layouts.app')

@section('title', 'Add book — ' . config('app.name'))

@section('content')
    <div class="mb-4">
        <a href="{{ route('books.index') }}" class="btn btn-link ps-0">← Back to books</a>
        <h1 class="h3 fw-semibold">Add a book</h1>
        <p class="text-muted mb-0">Enter the details below. All fields except description are required.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="post" action="{{ route('books.store') }}" novalidate>
                @csrf
                @include('books._form', ['book' => null])
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save book</button>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
