<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stock < 1) {
            return response()->json(['message' => 'Book out of stock'], 400);
        }

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'status' => 'borrowed',
        ]);

        $book->decrement('stock');

        return response()->json($transaction, 201);
    }

    public function update(Transaction $transaction)
    {
        $transaction->update([
            'returned_at' => now(),
            'status' => 'returned',
        ]);

        return response()->json($transaction);
    }
}
