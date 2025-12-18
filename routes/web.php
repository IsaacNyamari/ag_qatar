<?php

use App\Http\Controllers\UserInterfaceCotroller;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ChurchSettingsController;
use App\Http\Controllers\SermonController;
use App\Models\Testimonials;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [UserInterfaceCotroller::class, 'index'])->name('home');

Route::get('/home', [UserInterfaceCotroller::class, 'index'])->name('home');
Route::get('/about', [UserInterfaceCotroller::class, 'about'])->name('about');
Route::get('/sermons', [UserInterfaceCotroller::class, 'sermons'])->name('sermons');
Route::get('/sermons/{slug}', [UserInterfaceCotroller::class, 'showSermon'])->name('sermons.show');
Route::get('/events', [UserInterfaceCotroller::class, 'events'])->name('events');
Route::get('/give', [UserInterfaceCotroller::class, 'give'])->name('give');
Route::get('/contact', [UserInterfaceCotroller::class, 'contact'])->name('contact');

Route::get('/gallery', [UserInterfaceCotroller::class, 'gallery'])->name('gallery');
Route::get('/prayer-requests', [UserInterfaceCotroller::class, 'prayerRequests'])->name('prayer-requests');

/*
|--------------------------------------------------------------------------
| Ministries
|--------------------------------------------------------------------------
*/

Route::prefix('ministries')->name('ministries.')->group(function () {
    Route::get('/', [UserInterfaceCotroller::class, 'ministries'])->name('index');
    Route::get('/children', [UserInterfaceCotroller::class, 'childrenMinistry'])->name('children');
    Route::get('/youth', [UserInterfaceCotroller::class, 'youthMinistry'])->name('youth');
    Route::get('/women', [UserInterfaceCotroller::class, 'womenMinistry'])->name('women');
    Route::get('/men', [UserInterfaceCotroller::class, 'menMinistry'])->name('men');
});

/*
|--------------------------------------------------------------------------
| Dashboard (User)
|--------------------------------------------------------------------------
*/

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('/profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('home'); // or any route you prefer
})->name('logout')->middleware('auth');
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified']) // add 'admin' middleware later
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/dashboard/events', [AdminDashboardController::class, 'events'])
            ->name('events');

        Route::resource('/dashboard/sermons', SermonController::class);

        Route::get('/dashboard/users', [AdminDashboardController::class, 'users'])
            ->name('users');
        Route::resource('/dashboard/settings', ChurchSettingsController::class);
        // Route::get('/dashboard/settings/create',[ChurchSettingsController::class,''])
    });
require __DIR__ . '/auth.php';
