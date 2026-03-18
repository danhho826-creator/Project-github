<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Book;
class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $newBooks = Book::newBooks()->get();
        $featuredBooks = Book::featuredBooks()->get();
        $searchResults = null;
        $searchQuery = $request->get('search');
        if ($searchQuery) {
            $searchResults = Book::with('author', 'category')->
            where('is_active',true)
            ->where('title', 'like', '%' . $searchQuery . '%')
            ->get();
        }
        return view('welcome', compact('featuredBooks', 'searchResults', 'categories', 'newBooks', 'searchQuery'));

    }
    public function shop(request $request)
    {
        $query = Book::with('author', 'category')
        ->where('is_active', true);
        $Selectedcategories = (array) $request->get('categories', []);
        if(count($Selectedcategories) > 0){
           $query->whereIn('category_id', $Selectedcategories) ;
        }
        if($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%');
                
            });
        }
        $books = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();       
        return view('shop', compact('books', 'categories'));
        
    }
}                   



