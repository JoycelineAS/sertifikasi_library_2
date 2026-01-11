<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * Controller for managing Loan resources.
 */
class LoanController extends Controller
{
    /**
     * Display a listing of active and returned loans.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $activeLoans = Loan::whereNull('returned_at')->with(['book', 'member'])->latest()->get();
        $returnedLoans = Loan::whereNotNull('returned_at')->with(['book', 'member'])->latest('returned_at')->get();

        return view('loans.index', compact('activeLoans', 'returnedLoans'));
    }

    /**
     * Show the form for creating a new loan.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $books = Book::all();
        $members = Member::all();
        return view('loans.create', compact('books', 'members'));
    }

    /**
     * Store a newly created loan in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        // Stock Validation
        $activeLoansCount = Loan::where('book_id', $book->id)->whereNull('returned_at')->count();
        if ($activeLoansCount >= $book->stock) {
            return back()->withErrors(['book_id' => 'This book is currently out of stock (all copies are loaned out).'])->withInput();
        }

        $loanDate = Carbon::parse($validated['loan_date']);
        $dueDate = $loanDate->copy()->addDays(7);

        Loan::create([
            'book_id' => $validated['book_id'],
            'member_id' => $validated['member_id'],
            'loan_date' => $loanDate,
            'due_date' => $dueDate,
        ]);

        return redirect()->route('loans.index')->with('success', 'Loan record created successfully!');
    }

    /**
     * Update the specified loan in storage (Register Return).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Loan  $loan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Loan $loan)
    {
        $loan->update([
            'returned_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Book returned successfully!');
    }
}
