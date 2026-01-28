<?php

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\Auth\SocialAuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('videos', VideoController::class);
    Route::resource('articles', ArticleController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/auth/facebook', [SocialAuthController::class, 'redirectFacebook'])
    ->name('facebook.login');

Route::get('/auth/facebook/callback', [SocialAuthController::class, 'callbackFacebook'])
    ->name('facebook.callback');


Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
});
// Route Google Login
Route::get('/auth/google/callback', function () {

    $googleUser = Socialite::driver('google')->user();

    // CEK USER SUDAH ADA
    $user = User::where('email', $googleUser->email)->first();

    if (!$user) {
        // USER BARU → DEFAULT MEMBERSHIP A
        $user = User::create([
            'name' => $googleUser->name,
            'email' => $googleUser->email,
            'password' => bcrypt(str()->random(16)),
            'membership_type' => 'A',
        ]);
    }

    Auth::login($user);

    return redirect('/dashboard');
});


Route::middleware('auth')->get('/articles', [ContentController::class, 'articles'])->name('articles');
Route::middleware('auth')->get('/videos', [ContentController::class, 'videos'])->name('videos');

Route::middleware('auth')->get('/pricing', function () {
    return view('pricing');
})->name('pricing'); 

Route::middleware('auth')->post('/upgrade/{type}', function ($type) {

    if (!in_array($type, ['B', 'C'])) {
        abort(403);
    }

    auth()->user()->update([
        'membership_type' => $type
    ]);

    return redirect('/dashboard')->with('success', 'Membership berhasil diupgrade!');
});
require __DIR__.'/auth.php';
