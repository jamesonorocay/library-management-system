<tr>
    <td><a href="{{ route('books.show', $loan->book) }}">{{ $loan->book->title }}</a></td>
    @if ($showMember)
        <td>{{ $loan->user->name }}</td>
    @endif
    <td>{{ $loan->borrowed_at->format('M d, Y') }}</td>
    <td>{{ $loan->due_date->format('M d, Y') }}</td>
    <td>{{ $loan->returned_at ? $loan->returned_at->format('M d, Y') : '-' }}</td>
    <td><x-loan-status :loan="$loan" /></td>
    <td>{{ $loan->fine() > 0 ? 'PHP ' . number_format($loan->fine()) : '-' }}</td>
    <td class="actions-cell">
        @unless ($loan->isReturned())
            <form method="POST" action="{{ route('loans.return', $loan) }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn-sm btn-gold">Return</button>
            </form>
        @endunless
    </td>
</tr>
