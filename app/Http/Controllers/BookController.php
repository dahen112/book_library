<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookController extends Controller
{
    /** @var list<string> */
    private const ORDERABLE = ['title', 'author', 'genre', 'isbn', 'description'];

    public function index(): View
    {
        return view('books.index');
    }

    /**
     * Server-side data for jQuery DataTables (pagination, ordering, global search, column filters).
     */
    public function data(Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        $base = Book::query()->where('user_id', $userId);
        $recordsTotal = (clone $base)->count();

        $query = Book::query()->where('user_id', $userId);

        $global = $request->input('search.value');
        if (is_string($global) && $global !== '') {
            $term = '%'.$global.'%';
            $query->where(function ($q) use ($term): void {
                $q->where('title', 'like', $term)
                    ->orWhere('author', 'like', $term)
                    ->orWhere('genre', 'like', $term)
                    ->orWhere('isbn', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        foreach (self::ORDERABLE as $index => $column) {
            $colSearch = $request->input("columns.$index.search.value");
            if (is_string($colSearch) && $colSearch !== '') {
                $query->where($column, 'like', '%'.$colSearch.'%');
            }
        }

        $recordsFiltered = (clone $query)->count();

        $orderCol = (int) $request->input('order.0.column', 0);
        $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $sortColumn = self::ORDERABLE[$orderCol] ?? 'id';
        if (! in_array($sortColumn, self::ORDERABLE, true)) {
            $sortColumn = 'id';
        }
        $query->orderBy($sortColumn, $orderDir);

        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length < 0) {
            $length = 10;
        }
        $length = min($length, 100);

        $rows = $query->skip($start)->take($length)->get();

        $data = $rows->map(function (Book $book): array {
            $excerpt = Str::limit(strip_tags((string) $book->description), 80);

            return [
                'title' => e($book->title),
                'author' => e($book->author),
                'genre' => view('books.partials.genre-badge', ['genre' => $book->genre])->render(),
                'isbn' => e($book->isbn),
                'description' => e($excerpt),
                'actions' => view('books.partials.actions', ['book' => $book])->render(),
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function show(Book $book): View
    {
        $this->authorize('view', $book);

        return view('books.show', ['book' => $book]);
    }

    public function create(): View
    {
        return view('books.create');
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        Book::query()->create([
            'user_id' => (int) $request->user()->id,
            'title' => $request->validated('title'),
            'author' => $request->validated('author'),
            'genre' => $request->validated('genre'),
            'isbn' => $request->validated('isbn'),
            'description' => $request->validated('description'),
        ]);

        return redirect()->route('books.index')->with('status', __('Book created successfully.'));
    }

    public function edit(Book $book): View
    {
        $this->authorize('update', $book);

        return view('books.edit', ['book' => $book]);
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);

        $book->update($request->validated());

        return redirect()->route('books.index')->with('status', __('Book updated successfully.'));
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);

        $book->delete();

        return redirect()->route('books.index')->with('status', __('Book deleted successfully.'));
    }
}
