<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */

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
        'user_id' => Auth::user()->id, // ← DI SINI
        'book_id' => $book->id,
        'borrowed_at' => now(),
        'status' => 'borrowed',
    ]);

    $book->decrement('stock');

    return response()->json($transaction, 201);
}


    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Transaction $transaction)
{
    $transaction->update([
        'returned_at' => now(),
        'status' => 'returned'
    ]);
    return $transaction;
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }
}
