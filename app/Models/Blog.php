<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'image',
    ];

    public function categories()
    {
    return $this->belongsToMany(Category::class, 'category_blog', 'blog_id', 'category_id');
    }


    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function usersWhoFavorited()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
