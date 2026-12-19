<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /** Staff: every loan in the library, with filters. */
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $search = trim((string) $request->input('search', ''));

        $loans = Loan::with(['book', 'user'])
            ->when($status === 'active', fn ($q) => $q->active())
            ->when($status === 'overdue', fn ($q) => $q->overdue())
            ->when($status === 'returned', fn ($q) => $q->whereNotNull('returned_at'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('book', fn ($b) => $b->where('title', 'like', "%{$search}%"))
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('borrowed_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans', 'status', 'search'));
    }

    /** The logged-in user's own loans. */
    public function mine(Request $request)
    {
        $loans = $request->user()->loans()
            ->with('book.category')
            ->latest('borrowed_at')
            ->latest('id')
            ->paginate(10);

        return view('loans.mine', compact('loans'));
    }

    /** Borrow a book. */
    public function store(Request $request, Book $book)
    {
        $user = $request->user();

        if (! $book->isAvailable()) {
            return back()->with('error', 'Sorry, this book is already borrowed.');
        }

        if ($user->loans()->overdue()->exists()) {
            return back()->with('error', 'Please return your overdue books before borrowing another one.');
        }

        if ($user->loans()->active()->count() >= Loan::MAX_ACTIVE) {
            return back()->with('error', 'You can only borrow up to ' . Loan::MAX_ACTIVE . ' books at a time.');
        }

        $loan = Loan::create([
            'book_id'     => $book->id,
            'user_id'     => $user->id,
            'borrowed_at' => today(),
            'due_date'    => today()->addDays(Loan::LOAN_DAYS),
        ]);

        return redirect()->route('loans.mine')
            ->with('success', "You borrowed \"{$book->title}\". Please return it by "
                . $loan->due_date->format('M d, Y') . '.');
    }

    /** Return a book. Allowed for staff and for the person who borrowed it. */
    public function giveBack(Request $request, Loan $loan)
    {
        $user = $request->user();

        abort_unless($user->isStaff() || $loan->user_id === $user->id, 403);

        if ($loan->isReturned()) {
            return back()->with('error', 'This book was already returned.');
        }

        $loan->update(['returned_at' => today()]);

        $message = "\"{$loan->book->title}\" was returned.";
        if ($loan->fine() > 0) {
            $message .= ' Late fine: PHP ' . number_format($loan->fine()) . '.';
        }

        return back()->with('success', $message);
    }
}
