<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Models\Post;
use App\Models\Category;

// ======================================== 
// HALAMAN PUBLIC (TANPA LOGIN)
// ========================================

// Homepage dengan filter kategori dan search
Route::get('/', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect()->route('posts.index');
    }

    $categories = Category::all();
    
    $posts = Post::with(['category'])
        ->when(request('category'), function($query, $categorySlug) {
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        })
        ->when(request('search'), function($query, $search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(9)
        ->withQueryString();
    
    return view('users.awal', compact('posts', 'categories'));
})->name('home');

// ======================================== 
// HALAMAN ADMIN (PERLU LOGIN)
// ========================================

Route::middleware(['auth'])->group(function () {
    
    // Dashboard - redirect ke posts index
    Route::get('/dashboard', function () {
        return redirect()->route('posts.index');
    })->name('dashboard');
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Post Management Routes
    Route::resource('posts', PostController::class)->except(['show']);
    
    // Category Management Routes
    Route::resource('categories', CategoryController::class);
    
    // Tag Management Routes
    Route::resource('tags', TagController::class);
});

// ======================================== 
// DETAIL BERITA PUBLIC
// ⚠️ PENTING: Taruh di paling bawah setelah semua route admin
// ========================================

Route::get('/posts/{id}', function ($id) {
    $post = Post::with(['category'])->findOrFail($id);
    
    $relatedPosts = Post::where('category_id', $post->category_id)
        ->where('id', '!=', $post->id)
        ->latest()
        ->take(3)
        ->get();
    
    return view('posts.show', compact('post', 'relatedPosts'));
})->name('posts.show');

// Auth Routes
require __DIR__.'/auth.php';