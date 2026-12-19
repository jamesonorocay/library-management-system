<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    /** How many days a book can be kept. */
    public const LOAN_DAYS = 7;

    /** Max number of books a person can borrow at the same time. */
    public const MAX_ACTIVE = 3;

    /** Fine per overdue day, in pesos. */
    public const FINE_PER_DAY = 5;

    protected $fillable = ['book_id', 'user_id', 'borrowed_at', 'due_date', 'returned_at'];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_date'    => 'date',
            'returned_at' => 'date',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Loans that are not returned yet. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('returned_at');
    }

    /** Loans that are not returned and already past the due date. */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->whereNull('returned_at')
            ->whereDate('due_date', '<', today());
    }

    public function isReturned(): bool
    {
        return $this->returned_at !== null;
    }

    public function isOverdue(): bool
    {
        return ! $this->isReturned()
            && $this->due_date->toDateString() < today()->toDateString();
    }

    /** Number of days late (0 if on time). */
    public function daysLate(): int
    {
        $due = Carbon::parse($this->due_date->toDateString());
        $end = Carbon::parse(($this->returned_at ?? today())->toDateString());

        return max(0, (int) $due->diffInDays($end, false));
    }

    public function fine(): int
    {
        return $this->daysLate() * self::FINE_PER_DAY;
    }
}
