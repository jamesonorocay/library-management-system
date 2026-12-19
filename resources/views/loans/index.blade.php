@extends('layouts.app')
@section('title', 'All loans')
@section('content')
    <div class="page-head">
        <div>
            <h1>All loans</h1>
            <p class="muted-text">Track who borrowed what, and process returns.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('loans.index') }}" class="filter-bar loan-filter">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search book title or member name">
        <select name="status" aria-label="Status">
            <option value="all" @selected($status === 'all')>All loans</option>
            <option value="active" @selected($status === 'active')>Currently borrowed</option>
            <option value="overdue" @selected($status === 'overdue')>Overdue</option>
            <option value="returned" @selected($status === 'returned')>Returned</option>
        </select>
        <button type="submit" class="btn">Filter</button>
        @if ($search !== '' || $status !== 'all')
            <a href="{{ route('loans.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Member</th>
                        <th>Borrowed</th>
                        <th>Due</th>
                        <th>Returned</th>
                        <th>Status</th>
                        <th>Fine</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        @include('loans._row', ['loan' => $loan, 'showMember' => true])
                    @empty
                        <tr>
                            <td colspan="8" class="empty">No loans found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $loans->links('vendor.pagination.library') }}
@endsection
