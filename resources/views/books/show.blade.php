@extends('layouts.app')

@section('title', $book->title . ' — ' . config('app.name'))

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('books.partials.royal-book-ui-styles')
    <style>
        .books-show-card-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 45%, #1e293b 100%);
            border-bottom: 2px solid rgba(201, 162, 39, 0.45);
        }
        .books-show-card {
            border: 1px solid rgba(15, 23, 42, 0.08);
        }
    </style>
@endpush

@section('content')
    <div class="books-show-royal mb-4 font-sans" style="font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;">
        <a href="{{ route('books.index') }}" class="text-decoration-none small text-muted d-inline-flex align-items-center gap-1 mb-3">
            <span aria-hidden="true">←</span> {{ __('Back to library') }}
        </a>
        <div class="card border-0 shadow books-show-card overflow-hidden">
            <div class="books-show-card-header px-4 py-3">
                <h1 class="h4 mb-0 fw-semibold text-white">{{ $book->title }}</h1>
                <p class="mb-0 mt-1 small text-white-50">{{ $book->author }}</p>
            </div>
            <div class="card-body p-4 p-md-5 bg-white">
                <dl class="row mb-0 gy-3">
                    <dt class="col-sm-3 text-muted small text-uppercase" style="letter-spacing: 0.06em;">{{ __('Genre') }}</dt>
                    <dd class="col-sm-9 mb-0">
                        <span class="genre-pill genre-pill-lg">{{ e($book->genre) }}</span>
                    </dd>
                    <dt class="col-sm-3 text-muted small text-uppercase" style="letter-spacing: 0.06em;">{{ __('ISBN') }}</dt>
                    <dd class="col-sm-9 mb-0 font-monospace">{{ e($book->isbn) }}</dd>
                    <dt class="col-sm-3 text-muted small text-uppercase" style="letter-spacing: 0.06em;">{{ __('Description') }}</dt>
                    <dd class="col-sm-9 mb-0 text-body-secondary" style="white-space: pre-wrap;">{{ e($book->description ?? '—') }}</dd>
                </dl>
                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('books.edit', $book) }}" class="btn-royal btn-royal-edit px-4 py-2">{{ __('Edit book') }}</a>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-3">{{ __('Close') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
