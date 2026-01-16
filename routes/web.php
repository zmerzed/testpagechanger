<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UrlController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', EnsureSuperAdmin::class])
    ->group(function () {
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/list', [UserController::class, 'list'])
            ->name('users.list');
        
        Route::post('/users/{user}/confirm', [UserController::class, 'confirm'])
            ->name('users.confirm');
});

Route::middleware(['auth', EnsureSuperAdmin::class])->group(function () {
    Route::get('/urls', fn () => inertia('Urls/Index'))->name('urls.index');

    Route::get('/urls/list', [UrlController::class, 'index']);
    Route::post('/urls', [UrlController::class, 'store']);
    Route::put('/urls/{url}', [UrlController::class, 'update']);
    Route::delete('/urls/{url}', [UrlController::class, 'destroy']);
});


Route::get('/_https_check', function () {
    return [
        'secure' => request()->secure(),
        'scheme' => request()->getScheme(),
        'headers' => request()->headers->all(),
    ];
});

Route::get('/_debug/session', function () {
    session(['ping' => 'pong']);

    return [
        'session_id' => session()->getId(),
        'session_value' => session('ping'),
        'is_secure' => request()->isSecure(),
        'scheme' => request()->getScheme(),
        'url' => url('/'),
    ];
});

Route::get('/_proxy-test', function () {
    return [
        'scheme' => request()->getScheme(),
        'secure' => request()->isSecure(),
        'proto' => request()->header('x-forwarded-proto'),
        'host' => request()->getHost(),
        'url' => request()->fullUrl(),
    ];
});

Route::get('/current-user', function () {
    $user = Auth::user();

    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'roles' => $user->roles->pluck('name'), // If using Spatie roles
    ]);
})->middleware('auth');

Route::get('/__login_test', function () {
    return 'LOGIN OK';
});

require __DIR__.'/auth.php';
