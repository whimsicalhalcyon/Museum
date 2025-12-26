<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'welcome'])->name('welcome');
Route::get('/registration', [PageController::class, 'registration'])->name('registration');
Route::post('/reg', [\App\Http\Controllers\UserController::class, 'reg'])->name('reg');
Route::get('/authorization', [PageController::class, 'authorization'])->name('authorization');
Route::post('/auth', [\App\Http\Controllers\UserController::class, 'auth'])->name('auth');
Route::get('/logout', [\App\Http\Controllers\UserController::class, 'logout'])->name('logout');
Route::get('/account{user}', [PageController::class, 'account'])->name('account');

Route::get('/user/profile', [\App\Http\Controllers\PageController::class, 'profile'])->name('user.profile');
Route::put('/user/profile{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('user.profile.update');
Route::post('/user/exhibit/store', [\App\Http\Controllers\ExhibitController::class, 'store'])->name('user.exhibit.store');
Route::put('user/exhibit/update{exhibit}', [\App\Http\Controllers\ExhibitController::class, 'update'])->name('user.exhibit.update');
Route::delete('/user/exhibit/delete{exhibit}', [\App\Http\Controllers\ExhibitController::class, 'destroy'])->name('user.exhibit.destroy');
Route::post('/user/comment/store', [\App\Http\Controllers\CommentController::class, 'store'])->name('user.comment.store');
Route::post('/user/tag/store', [\App\Http\Controllers\TagController::class, 'store'])->name('user.tag.store');

Route::group(['middleware' => ['auth', 'courator']], function () {
    Route::get('courator/panel', [\App\Http\Controllers\PageController::class, 'panel'])->name('panel');
    Route::delete('/exhibit/delete/{exhibit}', [\App\Http\Controllers\ExhibitController::class, 'deleteCourator'])->name('courator.exhibit.deleteCourator');
    Route::get('/courator/report', [\App\Http\Controllers\ReportController::class, 'show'])->name('courator.report');
    Route::delete('/report{report}', [\App\Http\Controllers\ReportController::class, 'delete'])->name('courator.report.delete');
    Route::put('/exhibit/edit/{exhibit}', [\App\Http\Controllers\ExhibitController::class, 'edit'])->name('courator.exhibit.edit');
    Route::get('courator/sorted', [\App\Http\Controllers\ExhibitController::class, 'couratorSorted'])->name('courator.sorted');
});
Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('/admin/panel', [\App\Http\Controllers\PageController::class, 'panel'])->name('panel');
    Route::delete('/exhibit/delete{exhibit}', [\App\Http\Controllers\ExhibitController::class, 'deleteCourator'])->name('courator.exhibit.deleteCourator');
    Route::get('/report', [\App\Http\Controllers\ReportController::class, 'show'])->name('courator.report');
    Route::put('/exhibit/edit{exhibit}', [\App\Http\Controllers\ExhibitController::class, 'edit'])->name('courator.exhibit.edit');
    Route::get('/admin/index', [PageController::class, 'admin'])->name('admin.index');
    Route::put('/admin/user/role{user}', [\App\Http\Controllers\UserController::class, 'role'])->name('admin.user.role');
    Route::get('/sorted', [\App\Http\Controllers\ExhibitController::class, 'couratorSorted'])->name('courator.sorted');
    Route::get('/adminSorted', [\App\Http\Controllers\UserController::class, 'adminSorted'])->name('admin.sorted');
    Route::put('/admin/user/activate{user}', [\App\Http\Controllers\UserController::class, 'activate'])->name('admin.user.activate');
});

Route::get('/user/report', [\App\Http\Controllers\ReportController::class, 'index'])->name('user.report');
Route::post('/user/report/store', [\App\Http\Controllers\ReportController::class, 'store'])->name('user.report.store');

Route::get('/chronometer', [PageController::class, 'chronometer'])->name('chronometer');
Route::get('/room', [PageController::class, 'room'])->name('room');
Route::get('/chest', [PageController::class, 'chest'])->name('chest');

Route::put('/user/likes/update', [\App\Http\Controllers\LikeController::class, 'update'])->name('user.likes.update');
