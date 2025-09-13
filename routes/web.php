<?php

use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ArticleController;
use App\Models\AdminArticle;
use App\Models\Article;
use Illuminate\Support\Facades\Route;

// ホームページ
Route::get('/', [ArticleController::class, 'index'])->name('index');

// 記事作成ページを表示
Route::get('/create', [ArticleController::class, 'create'])->name('create');

// articleページを表示
Route::get('/article/{id}', function ($id) {
    $article = Article::findOrFail($id);
    return view('article', compact('article'));
});

// ホーム 新規記事の登録 保存
Route::post('/create', [ArticleController::class, 'store'])->name('store');

// 編集ページを表示する
// Route::get('/edit/{id}', [ArticleController::class, 'edit'])->name('edit');
// Route::put('/edit/{id}', [ArticleController::class, 'update'])->name('update');

// Deleteボタンで記事を削除する
// Route::delete('/article/{id}', [ArticleController::class, 'destroy'])->name('destroy');

// ユーザ登録画面
Route::get('/signup', [UserController::class, 'create'])->name('login.signup.create');
Route::post('/signup', [UserController::class, 'store'])->name('login.signup.store');

// ログイン認証
Route::get('/signin', [AuthController::class, 'showLoginForm'])->name('login.signin');
Route::post('/signin', [AuthController::class, 'login'])->name('login.signin.post');

// 管理者ページのホームを表示する
Route::get('/admin/home', [AdminArticleController::class, 'index'])->name('admin.home');
Route::post('/admin/articles', [AdminArticleController::class, 'store'])->name('admin.store');

// 管理者：作成ページを表示
Route::get('/admin/create', function () {
    return view('admin.create');
});

// 管理者：編集ページを表示する
Route::get('/admin/edit/{id}', [AdminArticleController::class, 'edit'])->name('admin.edit');
// 管理者：編集ページを更新する
Route::put('/admin/edit/{id}', [AdminArticleController::class, 'update'])->name('admin.update');

// 管理者：articleページを表示
Route::get('/admin/article/{id}', function ($id) {
    $article = AdminArticle::findOrFail($id);
    return view('admin.article', compact('article'));
});

// 管理者：Deleteボタンで記事を削除する
Route::delete('/admin/article/{id}', [AdminArticleController::class, 'destroy'])->name('admin.destroy');
