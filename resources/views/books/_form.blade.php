@php
    /** @var \App\Models\Book|null $book */
    $book = $book ?? null;
@endphp

<div class="row g-3">
    <div class="col-12">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" id="title" required maxlength="255"
               value="{{ old('title', $book?->title) }}"
               class="form-control @error('title') is-invalid @enderror">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="author" class="form-label">Author</label>
        <input type="text" name="author" id="author" required maxlength="150"
               value="{{ old('author', $book?->author) }}"
               class="form-control @error('author') is-invalid @enderror">
        @error('author')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="genre" class="form-label">Genre</label>
        <input type="text" name="genre" id="genre" required maxlength="100"
               value="{{ old('genre', $book?->genre) }}"
               class="form-control @error('genre') is-invalid @enderror">
        @error('genre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="isbn" class="form-label">ISBN</label>
        <input type="text" name="isbn" id="isbn" required maxlength="20"
               value="{{ old('isbn', $book?->isbn) }}"
               class="form-control @error('isbn') is-invalid @enderror"
               placeholder="978-0-123456-78-9">
        @error('isbn')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" rows="5" maxlength="65535"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Summary, notes, or synopsis">{{ old('description', $book?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
