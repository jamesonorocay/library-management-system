@props(['book'])
@php($loan = $book->activeLoan)
@if (! $loan)
    <span class="badge ok">Available</span>
@elseif ($loan->isOverdue())
    <span class="badge danger">Overdue</span>
@else
    <span class="badge warn">Borrowed</span>
@endif
