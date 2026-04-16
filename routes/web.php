<?php

use Illuminate\Support\Facades\Route;
// ↓ これが新しく追加する分！
use App\Http\Controllers\GreetingController;

// 1. トップページ（本物確認用）
Route::get('/', function () {
    return 'ついに本物を捕まえ、挨拶アプリ作成中！';
});

// 2. 教材の挨拶アプリ用（ここを追加！）
Route::get('/greeting', [GreetingController::class, 'showForm'])->name('greeting.form');
Route::post('/greeting', [GreetingController::class, 'greet'])->name('greeting.greet');

// 3. せっかくなので「こんにちは」も残しておく
Route::get('/hello', function () {
    return 'Good Morning';
});