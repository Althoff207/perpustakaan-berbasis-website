<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $books = Book::all();

        $books = Book::orderBy('id', 'desc')->get();
        // $books = Book::withTrashed()->get();
        // $books = Book::onlyTrashed()->get();
        // return view('backend.book.index');
        return view('backend.book.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.book.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'title' => ['required', 'max:100'],
            'author' => ['required']
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $book = new Book();
        $book->title = $request->title;
        $book->author = $request->author;
        // $book->publisher = $request->publisher ?? 'SMK BUDI LUHUR';
        if ($request->publisher != null) $book->publisher = $request->publisher;
        $book->save();

        return redirect()
            ->route('books.index')
            ->with('success', 'Succes add book data.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        return view('backend.book.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'max:100'],
            'author' => ['required']
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $book->title = $request->title;
        $book->author = $request->author;
        // $book->publisher = $request->publisher ?? 'SMK BUDI LUHUR';
        if ($request->publisher != null) $book->publisher = $request->publisher;
        $book->save();

        return redirect()
            ->route('books.index')
            ->with('success', 'Succes edit book data.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return back()->with('success', 'Success to delete.');
    }
}
