<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function toggle(Blog $blog)
    {
        $user = auth()->user();

        $favorite = Favorite::where('user_id', $user->id)
                            ->where('blog_id', $blog->id)
                            ->first();

        if ($favorite) {
            $favorite->delete();
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'blog_id' => $blog->id,
            ]);
        }

        return back()->with('success', 'Favorite updated.');
    }

    public function index()
    {
        $user = auth()->user();
        $blogs = $user->favoriteBlogs()->with('categories')->paginate(9);
        return view('frontend.favorites.index', compact('blogs'));
    }
}
