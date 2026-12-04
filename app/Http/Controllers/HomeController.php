<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua kategori untuk navigasi
        $categories = Category::all();
        
        // Query dasar untuk posts yang published
        $query = Post::where('status', 'published')
                    ->with('category')
                    ->orderBy('created_at', 'desc');
        
        // Filter berdasarkan kategori jika ada
        if ($request->has('category') && $request->category != '') {
            $category = Category::where('slug', $request->category)->first();
            
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }
        
        // Filter berdasarkan pencarian jika ada
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('content', 'like', '%' . $searchTerm . '%')
                  ->orWhere('author', 'like', '%' . $searchTerm . '%');
            });
        }
        
        // Paginate hasil
        $posts = $query->paginate(9);
        
        // Append query parameters ke pagination links
        $posts->appends($request->all());
        
        return view('home', compact('posts', 'categories'));
    }
}