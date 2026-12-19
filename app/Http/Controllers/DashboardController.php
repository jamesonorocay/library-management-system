<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalBooks = Book::count();
        $borrowed   = Loan::active()->count();
        $available  = max(0, $totalBooks - $borrowed);
        $overdue    = Loan::overdue()->count();

        $recentBooks = Book::with(['category', 'activeLoan'])
            ->latest()
            ->take(6)
            ->get();

        // staff see every overdue loan, members only see their own
        $overdueLoans = Loan::overdue()
            ->with(['book', 'user'])
            ->when(! $user->isStaff(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('due_date')
            ->take(5)
            ->get();

        $myLoans = $user->loans()
            ->active()
            ->with('book')
            ->orderBy('due_date')
            ->get();

        $categories = Category::withCount('books')
            ->orderByDesc('books_count')
            ->orderBy('name')
            ->get();
        $maxInCategory = max(1, (int) $categories->max('books_count'));

        $memberCount = $user->isStaff()
            ? User::where('role', 'member')->count()
            : null;

        return view('dashboard', compact(
            'totalBooks', 'borrowed', 'available', 'overdue',
            'recentBooks', 'overdueLoans', 'myLoans',
            'categories', 'maxInCategory', 'memberCount'
        ));
    }
}
