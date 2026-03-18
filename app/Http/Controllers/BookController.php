<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all() ;
       return view('admin.book.index', compact('books')) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = Author::all() ;
        $categories = Category::all() ;
     return view('admin.book.create', compact('authors', 'categories')) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
                'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_url' => 'nullable|url',
            'original_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'sold_quantity' => 'required|integer|min:0',
            'author_id' => 'required|exists:authors,id',
            'category_id' => 'required|exists:categories,id',
        ]);
        
        $book = Book::create($data) ;
       return redirect()->route('admin.books.show', compact('book'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::findOrFail($id);
       return view('admin.book.show', compact('book')) ;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::findOrFail($id) ;
        $authors = Author::all() ;
        $categories = Category::all() ;
     return view('admin.book.edit', compact('book', 'authors', 'categories')) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id) ;
        // validate dữ liệu đầu vào
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_url' => 'nullable|url',
            'original_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'sold_quantity' => 'required|integer|min:0',
            'author_id' => 'required|exists:authors,id',
            'category_id' => 'required|exists:categories,id',
        ]) ;
        $book->update($data) ;
       return redirect()->route('admin.books.show', compact('book')) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
     $book = Book::findOrFail($id) ;
        $book->delete() ;
         return redirect()->route('admin.books.index') ;
    }
}