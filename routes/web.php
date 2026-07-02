<?php

use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/admin');
});

// Redirect for short links. Codes are 6-char lowercase alphanumeric strings,
// so this never collides with the Filament panel path (/admin) or its assets.
Route::get('/{code}', RedirectController::class)
    ->where('code', '[a-z0-9]{6}')
    ->name('short-link.redirect');
