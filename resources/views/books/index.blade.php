@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <div class="page-head">
        <div>
            <h1>Books</h1>
            <p class="muted-text">Browse the library catalog.</p>
        </div>
        @auth
            @if (auth()->user()->isStaff())
                <a href="{{ route('books.create') }}" class="btn">+ Add book</a>
            @endif
        @endauth
    </div>

    <form method="GET" action="{{ route('books.index') }}" class="filter-bar">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search title or author">

        <select name="category" aria-label="Category">
            <option value="">All categories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected((string) $category === (string) $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="status" aria-label="Availability">
            <option value="">Any status</option>
            <option value="available" @selected($status === 'available')>Available</option>
            <option value="borrowed" @selected($status === 'borrowed')>Borrowed</option>
        </select>

        <select name="sort" aria-label="Sort by">
            <option value="title" @selected($sort === 'title')>Title A-Z</option>
            <option value="author" @selected($sort === 'author')>Author A-Z</option>
            <option value="newest" @selected($sort === 'newest')>Newest added</option>
            <option value="year" @selected($sort === 'year')>Year published</option>
        </select>

        <button type="submit" class="btn">Filter</button>
        @if ($search !== '' || $category || $status || $sort !== 'title')
            <a href="{{ route('books.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <div class="chips">
        <a href="{{ route('books.index', request()->except(['category', 'page'])) }}"
            @class(['chip', 'active' => ! $category])>All</a>
        @foreach ($categories as $cat)
            <a href="{{ route('books.index', array_merge(request()->except(['category', 'page']), ['category' => $cat->id])) }}"
                @class(['chip', 'active' => (string) $category === (string) $cat->id])>{{ $cat->name }}</a>
        @endforeach
    </div>

    <p class="result-count">{{ $books->total() }} {{ \Illuminate\Support\Str::plural('book', $books->total()) }} found</p>

    @if ($books->isEmpty())
        <div class="panel empty">
            <p>No books match your filters.</p>
            <a href="{{ route('books.index') }}" class="btn btn-ghost">Clear filters</a>
        </div>
    @else
        <div class="book-grid">
            @foreach ($books as $book)
                @include('books._card', ['book' => $book])
            @endforeach
        </div>
    @endif

    {{ $books->links('vendor.pagination.library') }}
@endsection
