<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookPageController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('welcome', compact('books'));
    }

    public function store(Request $request)
    {
        Book::create($request->only([
            'title','author','year','stock'
        ]));

        return redirect('/');
    }
}
