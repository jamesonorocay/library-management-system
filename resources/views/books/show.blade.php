@extends('layouts.app')
@section('title', $book->title)
@section('content')
    @php($loan = $book->activeLoan)
    @php($isStaff = auth()->check() && auth()->user()->isStaff())

    <a href="{{ route('books.index') }}" class="back-link">&larr; Back to books</a>

    <div class="detail">
        <div>
            <x-book-cover :book="$book" />
        </div>

        <div>
            @if ($book->category)
                <a href="{{ route('books.index', ['category' => $book->category_id]) }}" class="badge cat" style="text-decoration:none">{{ $book->category->name }}</a>
            @endif
            <h1>{{ $book->title }}</h1>
            <p class="byline">by {{ $book->author }}@if ($book->year), {{ $book->year }}@endif</p>

            <p><x-book-status :book="$book" /></p>

            @if ($book->description)
                <p>{{ $book->description }}</p>
            @endif

            @if ($loan)
                <p class="muted-text">
                    Due back on <strong>{{ $loan->due_date->format('M d, Y') }}</strong>
                    @if ($isStaff) &middot; borrowed by {{ $loan->user->name }} @endif
                </p>
            @endif

            <div class="actions">
                @guest
                    <a href="{{ route('login') }}" class="btn">Sign in to borrow</a>
                @endguest

                @auth
                    @if (! $loan)
                        <form method="POST" action="{{ route('loans.store', $book) }}" class="inline-form">
                            @csrf
                            <button type="submit" class="btn">Borrow this book</button>
                        </form>
                    @elseif ($isStaff || $loan->user_id === auth()->id())
                        <form method="POST" action="{{ route('loans.return', $loan) }}" class="inline-form">
                            @csrf
                            <button type="submit" class="btn btn-gold">Return this book</button>
                        </form>
                    @endif

                    @if ($isStaff)
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-ghost">Edit</a>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline-form"
                            onsubmit="return confirm('Delete this book? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </div>
@endsection
