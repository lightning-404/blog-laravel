<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;

class BlogController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $blogs = Blog::with('categories')->latest()->paginate(9);
        return view('frontend.blogs.index', compact('blogs', 'categories'));
    }

    public function show(Blog $blog)
    {
        $blog->load('categories');
        return view('frontend.blogs.show', compact('blog'));
    }

    public function byCategory(Category $category)
    {
        $categories = Category::all();
        $blogs = $category->blogs()->with('categories')->latest()->paginate(9);
        return view('frontend.blogs.index', compact('blogs', 'categories', 'category'));
    }
}
