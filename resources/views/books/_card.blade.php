@php($isStaff = auth()->check() && auth()->user()->isStaff())
<article class="book-card">
    <a href="{{ route('books.show', $book) }}" class="cover-link" tabindex="-1" aria-hidden="true">
        <x-book-cover :book="$book" />
    </a>
    <div class="book-info">
        <div>
            @if ($book->category)
                <span class="badge cat">{{ $book->category->name }}</span>
            @endif
        </div>
        <h3><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
        <p class="muted-text">{{ $book->author }}@if ($book->year) &middot; {{ $book->year }}@endif</p>
        <div class="card-foot">
            <x-book-status :book="$book" />
            <span class="card-actions">
                @auth
                    @if ($book->isAvailable())
                        <form method="POST" action="{{ route('loans.store', $book) }}" class="inline-form">
                            @csrf
                            <button type="submit" class="btn btn-sm">Borrow</button>
                        </form>
                    @endif
                    @if ($isStaff)
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-ghost">Edit</a>
                    @endif
                @endauth
            </span>
        </div>
    </div>
</article>
