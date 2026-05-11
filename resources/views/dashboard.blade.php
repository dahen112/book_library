@extends('layouts.app')

@section('title', 'Dashboard — ' . config('app.name'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 fw-semibold">Dashboard</h1>
            <p class="text-muted mb-0">Signed in as {{ auth()->user()->email }}</p>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-primary">Manage books</a>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted fw-semibold mb-2">Your books</h2>
                    <p class="display-6 fw-bold text-primary mb-0">{{ $bookCount }}</p>
                    <p class="small text-muted mb-0 mt-2">Total titles in your catalog.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted fw-semibold mb-3">Quick actions</h2>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('books.create') }}" class="btn btn-outline-primary">Add a book</a>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">View library table</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
