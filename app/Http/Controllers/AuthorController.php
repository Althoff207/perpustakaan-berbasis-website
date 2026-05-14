<?php

namespace App\Http\Controllers;

use App\Models\author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = Author::orderBy('id', 'desc')->get();
        return view('backend.author.index', compact('authors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.author.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'username' => ['required', 'max:100'],
            'email' => ['required', 'max:150'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $author = new Author();
        $author->name = $request->name;
        $author->username = $request->username;
        $author->email = $request->email;
        // $book->publisher = $request->publisher ?? 'SMK BUDI LUHUR';
        // if ($request->publisher != null) $book->publisher = $request->publisher;
        $author->save();

        return redirect()
            ->route('authors.index')
            ->with('success', 'Succes add book data.');
    }

    /**
     * Display the specified resource.
     */
    public function show(author $author)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(author $author)
    {
        return view('backend.author.edit', compact('author'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, author $author)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'username' => ['required', 'max:100'],
            'email' => ['required', 'max:150'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $author->name = $request->name;
        $author->username = $request->username;
        $author->email = $request->email;
        // $book->publisher = $request->publisher ?? 'SMK BUDI LUHUR';
        // if ($request->publisher != null) $author->publisher = $request->publisher;
        $author->save();

        return redirect()
            ->route('authors.index')
            ->with('success', 'Succes edit author data.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(author $author)
    {
        $author->delete();

        return back()->with('success', 'Success to delete.');
    }
}
