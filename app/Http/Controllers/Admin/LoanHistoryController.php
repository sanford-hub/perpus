<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;

class LoanHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['user', 'book'])
            ->orderBy('borrowed_at', 'desc');

        // Filter by status
        if ($request->status) {
            if ($request->status === 'active') {
                $query->whereNull('returned_at');
            } elseif ($request->status === 'returned') {
                $query->whereNotNull('returned_at');
            } elseif ($request->status === 'overdue') {
                $query->whereNull('returned_at')
                    ->where('due_date', '<', now());
            }
        }

        // Filter by user
        if ($request->user) {
            $query->where('user_id', $request->user);
        }

        // Search by user name or book title
        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })->orWhereHas('book', function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            });
        }

        $loans = $query->paginate(15);
        $users = User::where('role', 'member')->get();

        $totalLoans = Loan::count();
        $activeLoans = Loan::whereNull('returned_at')->count();
        $overdueLoans = Loan::whereNull('returned_at')
            ->where('due_date', '<', now())
            ->count();

        return view('admin.loan-history', compact(
            'loans',
            'users',
            'totalLoans',
            'activeLoans',
            'overdueLoans'
        ));
    }

    public function show(Loan $loan)
    {
        return view('admin.loan-detail', compact('loan'));
    }
}
