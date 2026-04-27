<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = auth()->user()->loans()
            ->with('book')
            ->orderBy('borrowed_at', 'desc')
            ->get();

        return view('loans.index', ['loans' => $loans]);
    }

    public function borrow(Book $book)
    {
        $user = auth()->user();

        // Check if user already has this book borrowed
        $userHasBook = Loan::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->whereNull('returned_at')
            ->exists();

        if ($userHasBook) {
            return redirect()->route('loans.index')->with('error', 'Anda sudah meminjam buku ini.');
        }

        // Check if book is already borrowed by another user
        $bookIsAvailable = Loan::where('book_id', $book->id)
            ->whereNull('returned_at')
            ->doesntExist();

        if (!$bookIsAvailable) {
            $borrower = Loan::where('book_id', $book->id)
                ->whereNull('returned_at')
                ->first();
            
            return redirect()->route('loans.index')->with('error', 'Maaf, buku ini sedang dipinjam oleh ' . $borrower->user->name . '. Silakan coba lagi nanti.');
        }

        Loan::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_date' => now()->addDays(14),
        ]);

        return redirect()->route('loans.index')->with('success', 'Buku berhasil dipinjam. Batas pengembalian 14 hari.');
    }

    public function returnBook(Loan $loan)
    {
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        $loan->update(['returned_at' => now()]);

        $message = $loan->isOverdue()
            ? 'Buku berhasil dikembalikan (terlambat).'
            : 'Buku berhasil dikembalikan tepat waktu.';

        return redirect()->route('loans.index')->with('success', $message);
    }
}
