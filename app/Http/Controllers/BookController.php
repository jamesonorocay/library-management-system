<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search   = trim((string) $request->input('search', ''));
        $category = $request->input('category');
        $status   = $request->input('status');
        $sort     = $request->input('sort', 'title');

        $books = Book::with(['category', 'activeLoan'])
            // search by title or author (grouped so other filters still work)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            // filter by category
            ->when($category, fn ($query) => $query->where('category_id', $category))
            // filter by availability
            ->when($status === 'available', fn ($query) => $query->whereDoesntHave('activeLoan'))
            ->when($status === 'borrowed', fn ($query) => $query->whereHas('activeLoan'));

        match ($sort) {
            'author' => $books->orderBy('author')->orderBy('title'),
            'newest' => $books->latest()->orderBy('title'),
            'year'   => $books->orderByDesc('year')->orderBy('title'),
            default  => $books->orderBy('title'),
        };

        $books = $books->paginate(12)->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories', 'search', 'category', 'status', 'sort'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        $book->load(['category', 'activeLoan.user']);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            // remove the old photo so it does not pile up in storage
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']); // no new photo: keep the old one
        }

        $book->update($data);

        return redirect()->route('books.show', $book)
            ->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
