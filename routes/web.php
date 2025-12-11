<?php

use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Frontend\BlogController as FrontBlogController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;

// =================== FRONTEND ===================

// الصفحة الرئيسية → عرض كل المدونات
Route::get('/', [FrontBlogController::class, 'index'])->name('home');

// عرض تفاصيل Blog
Route::get('/blogs/{blog}', [FrontBlogController::class, 'show'])->name('blogs.show');

// فلترة حسب الفئة
Route::get('/category/{category}', [FrontBlogController::class, 'byCategory'])->name('blogs.byCategory');


// =================== FAVORITES ===================

Route::middleware('auth')->group(function () {
    Route::post('/blogs/{blog}/favorite', [FavoriteController::class, 'toggle'])->name('blogs.favorite');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
});


// =================== ADMIN PANEL ===================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // IMPORTANT: Put trash routes BEFORE the resource!
        Route::get('blogs/trash', [AdminBlogController::class, 'trash'])->name('blogs.trash');
        Route::post('blogs/{id}/restore', [AdminBlogController::class, 'restore'])->name('blogs.restore');
        Route::delete('blogs/{id}/force-delete', [AdminBlogController::class, 'forceDelete'])->name('blogs.forceDelete');

        // resource must come AFTER trash routes!
        Route::resource('blogs', AdminBlogController::class);

        Route::resource('categories', AdminCategoryController::class)->except(['show']);
    });

    Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');



// =================== BREEZE AUTH ROUTES ===================

require __DIR__.'/auth.php';
