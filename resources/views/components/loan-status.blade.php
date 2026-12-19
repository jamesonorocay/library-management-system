@props(['loan'])
@if ($loan->isReturned())
    <span class="badge muted">Returned</span>
@elseif ($loan->isOverdue())
    <span class="badge danger">Overdue</span>
@else
    <span class="badge warn">Borrowed</span>
@endif
