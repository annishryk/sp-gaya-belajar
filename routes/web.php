<?php

use App\Models\Category;
use App\Http\Middleware\isAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminJawabanController;
use App\Http\Controllers\AdminPertanyaanController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardPostController;

Route::get('/', function () {
    return view('home', [
        'title' => 'Home',
        'active' => 'home'
    ]);
});

Route::get('/about', function () {
    return view('about', [
        'title' => 'About',
        "name" => "Annisa Haryoko",
        'active' => 'about',
        "image" => "about-me.PNG"
    ]);
});

Route::get('/posts', [PostController::class, 'index']);
// halaman single post
Route::get('posts/{post:slug}', [PostController::class, 'show']);


Route::get('/categories', function() {
    return view('categories', [
        'title' => 'Post Categories',
        'active' => 'categories',
        'categories' => Category::all()
    ]);
});

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/dashboard', function() {
        return view('dashboard.index');
    })->middleware('auth');

Route::get('/dashboard/posts/checkSlug', [DashboardPostController::class, 'checkSlug'])->middleware('admin');
Route::resource('/dashboard/posts', DashboardPostController::class)->middleware('admin');

Route::get('/dashboard/categories/checkSlug', [AdminCategoryController::class, 'checkSlug'])->middleware('admin');
Route::resource('/dashboard/categories', AdminCategoryController::class)->middleware('admin');

// Route::get('/dashboard/diagnosa', [DiagnosaController::class, 'index'])->name('dashboard.diagnosa.index')->middleware('auth');
// Route::post('/dashboard/diagnosa/next', [DiagnosaController::class, 'nextQuestion'])->name('dashboard.diagnosa.next')->middleware('auth');
// Route::post('/dashboard/diagnosa/hasil', [DiagnosaController::class, 'hasil'])->name('dashboard.diagnosa.hasil')->middleware('auth');
// Route::get('/dashboard/diagnosa/riwayat', [DiagnosaController::class, 'riwayat'])->name('dashboard.diagnosa.riwayat');

// Route::middleware(['auth'])->group(function () {
//     Route::get('/dashboard/diagnosa', [DiagnosaController::class, 'index'])->name('dashboard.diagnosa.index');
//     Route::post('/dashboard/diagnosa/next', [DiagnosaController::class, 'nextQuestion'])->name('dashboard.diagnosa.next');
//     Route::post('/dashboard/diagnosa/hasil', [DiagnosaController::class, 'hasil'])->name('dashboard.diagnosa.hasil');
//     Route::get('/dashboard/diagnosa/hasil', [DiagnosaController::class, 'hasil'])->name('dashboard.diagnosa.hasil');
//     Route::match(['get', 'post'], '/dashboard/diagnosa/hasil', [DiagnosaController::class, 'hasil'])->name('dashboard.diagnosa.hasil');
//     Route::get('/dashboard/diagnosa/riwayat', [DiagnosaController::class, 'riwayat'])->name('dashboard.diagnosa.riwayat');
//     Route::get('/dashboard/riwayat', [DiagnosaController::class, 'riwayat'])->name('dashboard.diagnosa.riwayat');
// });

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/diagnosa', [DiagnosaController::class, 'index'])->name('dashboard.diagnosa.index');
    Route::post('/dashboard/diagnosa/next', [DiagnosaController::class, 'nextQuestion'])->name('dashboard.diagnosa.next');
    Route::post('/dashboard/diagnosa/hasil', [DiagnosaController::class, 'hasil'])->name('dashboard.diagnosa.hasil');
    Route::get('/dashboard/riwayat', [DiagnosaController::class, 'riwayat'])->name('dashboard.diagnosa.riwayat');
});


Route::resource('/dashboard/questions', AdminPertanyaanController::class)->except('show')->middleware('admin');

Route::resource('/dashboard/answers', AdminJawabanController::class)->middleware('admin');

Route::resource('/dashboard/users', AdminUserController::class)->middleware('admin');
