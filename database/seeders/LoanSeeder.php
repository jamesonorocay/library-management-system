<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    /** A few sample loans so the dashboard has something to show. */
    public function run(): void
    {
        $maria = User::where('email', 'member@example.com')->first();
        $juan  = User::where('email', 'juan@example.com')->first();

        if (! $maria || ! $juan) {
            return;
        }

        $book = fn (string $title) => Book::where('title', $title)->first();

        // Maria: one borrowed on time, one overdue
        Loan::create([
            'book_id' => $book('Atomic Habits')->id,
            'user_id' => $maria->id,
            'borrowed_at' => today()->subDays(2),
            'due_date' => today()->addDays(5),
        ]);
        Loan::create([
            'book_id' => $book('1984')->id,
            'user_id' => $maria->id,
            'borrowed_at' => today()->subDays(20),
            'due_date' => today()->subDays(13),
        ]);

        // Juan: one borrowed, one already returned
        Loan::create([
            'book_id' => $book('Noli Me Tangere')->id,
            'user_id' => $juan->id,
            'borrowed_at' => today()->subDays(4),
            'due_date' => today()->addDays(3),
        ]);
        Loan::create([
            'book_id' => $book('The Hobbit')->id,
            'user_id' => $juan->id,
            'borrowed_at' => today()->subDays(15),
            'due_date' => today()->subDays(8),
            'returned_at' => today()->subDays(9),
        ]);
    }
}
