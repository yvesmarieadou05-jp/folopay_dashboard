<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/login', fn () => view('auth.login'))->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $identifiants = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
    Auth::setRememberDuration(720); // 12 heures
    if (! Auth::attempt($identifiants, $request->boolean('remember'))) {
        return back()->withErrors(['email' => 'Identifiants incorrects.'])->onlyInput('email');
    }
    $request->session()->regenerate();
    return redirect()->intended('/dashboard');
})->middleware(['guest', 'throttle:5,1']);

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->middleware('auth');

Route::get('/dashboard', DashboardController::class)->middleware('auth');
Route::get('/transactions', TransactionController::class)->middleware('auth');