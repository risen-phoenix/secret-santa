<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SecretSantaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [SecretSantaController::class, 'landing'])->name('landing');
Route::post('/import-people', [SecretSantaController::class, 'importPeople'])->name('import.people');
Route::get('/setup', [SecretSantaController::class, 'setup'])->name('setup');
Route::get('/dashboard', [SecretSantaController::class, 'index'])->name('secret-santa.index');
Route::post('/assign', [SecretSantaController::class, 'assign'])->name('secret-santa.assign');
Route::post('/reset', [SecretSantaController::class, 'reset'])->name('secret-santa.reset');
Route::post('/wishlist/add', [SecretSantaController::class, 'addWishlistItem'])->name('wishlist.add');
Route::post('/wishlist/remove', [SecretSantaController::class, 'removeWishlistItem'])->name('wishlist.remove');
Route::post('/wishlist/import', [SecretSantaController::class, 'importWishlist'])->name('wishlist.import');
Route::post('/rsvp/toggle', [SecretSantaController::class, 'toggleRsvp'])->name('rsvp.toggle');
