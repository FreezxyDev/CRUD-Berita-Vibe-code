<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        
        $posts = Post::with(['category', 'tags'])
            ->when($request->category, function($query, $categorySlug) {
                $query->whereHas('category', function($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            })
            ->latest()
            ->paginate(9);
        
        return view('welcome', compact('posts', 'categories'));
    }

    public function show($id)
    {
        $post = Post::with(['category', 'tags'])->findOrFail($id);
        
        // Related posts (dari kategori yang sama)
        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest()
            ->take(3)
            ->get();
        
        return view('posts.show', compact('post', 'relatedPosts'));
    }
}