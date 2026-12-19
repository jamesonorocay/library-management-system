@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="page-head">
        <div>
            <h1>Welcome back, {{ strtok(auth()->user()->name, ' ') }}</h1>
            <p class="muted-text">Here is what is happening in the library today.</p>
        </div>
        @if (auth()->user()->isStaff())
            <a href="{{ route('books.create') }}" class="btn">+ Add book</a>
        @else
            <a href="{{ route('books.index') }}" class="btn">Browse books</a>
        @endif
    </div>

    <div class="stats">
        <div class="stat">
            <div class="num">{{ $totalBooks }}</div>
            <div class="label">Total books</div>
        </div>
        <div class="stat ok">
            <div class="num">{{ $available }}</div>
            <div class="label">Available</div>
        </div>
        <div class="stat warn">
            <div class="num">{{ $borrowed }}</div>
            <div class="label">Borrowed</div>
        </div>
        <div class="stat danger">
            <div class="num">{{ $overdue }}</div>
            <div class="label">Overdue</div>
        </div>
        @if ($memberCount !== null)
            <div class="stat">
                <div class="num">{{ $memberCount }}</div>
                <div class="label">Members</div>
            </div>
        @endif
    </div>

    <div class="grid-2">
        <section class="panel">
            <h2>
                {{ auth()->user()->isStaff() ? 'Overdue loans' : 'Your overdue books' }}
                @if (auth()->user()->isStaff())
                    <a href="{{ route('loans.index', ['status' => 'overdue']) }}">View all</a>
                @endif
            </h2>
            @if ($overdueLoans->isEmpty())
                <p class="muted-text">Nothing is overdue. Great job!</p>
            @else
                <ul class="mini-list">
                    @foreach ($overdueLoans as $loan)
                        <li>
                            <div>
                                <span class="title">{{ $loan->book->title }}</span>
                                <small>
                                    @if (auth()->user()->isStaff()) {{ $loan->user->name }} &middot; @endif
                                    due {{ $loan->due_date->format('M d, Y') }}
                                </small>
                            </div>
                            <div>
                                <span class="badge danger">{{ $loan->daysLate() }} day(s) late</span>
                                <small>Fine: PHP {{ number_format($loan->fine()) }}</small>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="panel">
            <h2>Books by category</h2>
            @forelse ($categories as $cat)
                <div class="bar-row">
                    <a href="{{ route('books.index', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: {{ round($cat->books_count / $maxInCategory * 100) }}%"></div>
                    </div>
                    <span>{{ $cat->books_count }}</span>
                </div>
            @empty
                <p class="muted-text">No categories yet.</p>
            @endforelse
        </section>
    </div>

    <section class="panel">
        <h2>My borrowed books <a href="{{ route('loans.mine') }}">View all</a></h2>
        @if ($myLoans->isEmpty())
            <p class="muted-text">You have no borrowed books right now.</p>
        @else
            <ul class="mini-list">
                @foreach ($myLoans as $loan)
                    <li>
                        <div>
                            <span class="title">
                                <a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a>
                            </span>
                            <small>Due {{ $loan->due_date->format('M d, Y') }}</small>
                        </div>
                        <div>
                            <x-loan-status :loan="$loan" />
                            <form method="POST" action="{{ route('loans.return', $loan) }}" class="inline-form">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-ghost">Return</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <h2>Recently added books</h2>
    <div class="book-grid">
        @foreach ($recentBooks as $book)
            @include('books._card', ['book' => $book])
        @endforeach
    </div>
@endsection
