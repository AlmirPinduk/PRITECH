<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\IssueMemberController;
use App\Http\Controllers\IssueTagController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/projects');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'can:manage-users'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', AdminUserController::class)->only(['index', 'edit', 'update', 'destroy']);
    });

Route::resource('projects', ProjectController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

Route::resource('projects', ProjectController::class)->only(['index', 'show']);

Route::resource('issues', IssueController::class);

// Tags: list + create (attach/detach handled below via AJAX-only endpoints).
Route::resource('tags', TagController::class)->only(['index', 'store']);

// Attach / detach tags on an issue via AJAX.
Route::post('issues/{issue}/tags/{tag}', [IssueTagController::class, 'store'])->name('issues.tags.attach');
Route::delete('issues/{issue}/tags/{tag}', [IssueTagController::class, 'destroy'])->name('issues.tags.detach');

// Comments via AJAX (list paginated + create).
Route::get('issues/{issue}/comments', [CommentController::class, 'index'])->name('issues.comments.index');
Route::post('issues/{issue}/comments', [CommentController::class, 'store'])->name('issues.comments.store');

// Bonus: assign/unassign members (users) to an issue via AJAX.
Route::post('issues/{issue}/members/{user}', [IssueMemberController::class, 'store'])->name('issues.members.attach');
Route::delete('issues/{issue}/members/{user}', [IssueMemberController::class, 'destroy'])->name('issues.members.detach');

/*
|--------------------------------------------------------------------------
| Bonus: Project ownership authorization
|--------------------------------------------------------------------------
| Project create/store/edit/update/destroy routes are protected by auth.
| Project edit/update/destroy also call $this->authorize() inside
| ProjectController, backed by App\Policies\ProjectPolicy, so only the
| project owner can update or delete their own project.
*/
