<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        // Code to retrieve and display a list of books would go here
        $books = Book::all();
        return view('books.index', compact('books'));
    }
    public function create()
    {
        return view('books.create',);
    }
    public function store(Request $request)
    {
        $request->validate([
            'bookname' => 'required|string|max:225',
            'booktitle' => 'required|string|max:225',
            'author' => 'required|string|max:225',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads', 'public');
        }
        Book::create([
            'bookname' => $request->bookname,
            'booktitle' => $request->booktitle,
            'author' => $request->author,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath
        ]);

        // Code to save the book to the database would go here

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }

    public function show(Book $book)
    {
        // Code to retrieve and display a single book would go here
        return view('books.view', compact('book'));
    }
    public function edit(Book $book)
    {
        // Code to retrieve the book and display the edit form would go here
        return view('books.edit', compact('book'));
    }
    public function update(Request $request, Book $book)
    {
        // Code to validate and update the book in the database would go here
        $request->validate([
            'bookname' => 'required|string|max:225',
            'booktitle' => 'required|string|max:225',
            'author' => 'required|string|max:225',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $book->image;

        if ($request->hasFile('image')) {
            // Delete the old image 
             if ($book->image && file_exists(public_path('storage/' . $book->image))) {
            unlink(public_path('storage/' . $book->image));
        }
            $imagePath = $request->file('image')->store('uploads', 'public');
        }

        $book->update([
            'bookname' => $request->bookname,
            'booktitle' => $request->booktitle,
            'author' => $request->author,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath
        ]);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book){
    // ✅ លុបរូបភាពចាស់ (ប្រសិនបើមាន)
    if ($book->image && file_exists(public_path('storage/' . $book->image))) {
        unlink(public_path('storage/' . $book->image));
    }

    // ✅ លុប student
    $book->delete();

    return redirect()->route('books.index')->with('success', 'Student deleted successfully');
}
}
