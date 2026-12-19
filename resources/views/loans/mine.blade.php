@extends('layouts.app')
@section('title', 'My loans')
@section('content')
    <div class="page-head">
        <div>
            <h1>My loans</h1>
            <p class="muted-text">
                Books are lent for {{ \App\Models\Loan::LOAN_DAYS }} days. You can borrow up to
                {{ \App\Models\Loan::MAX_ACTIVE }} at a time. Late fine: PHP {{ \App\Models\Loan::FINE_PER_DAY }} per day.
            </p>
        </div>
        <a href="{{ route('books.index', ['status' => 'available']) }}" class="btn">Find a book</a>
    </div>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Book</th>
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
                        @include('loans._row', ['loan' => $loan, 'showMember' => false])
                    @empty
                        <tr>
                            <td colspan="7" class="empty">You have not borrowed any books yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $loans->links('vendor.pagination.library') }}
@endsection
