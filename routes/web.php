<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationContextController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware([
    'auth',
    'verified',
    'organization.context',
])->name('dashboard');



Route::middleware('auth')->group(function () {

    Route::get(
        '/organization-context',
        [OrganizationContextController::class, 'index']
    )->middleware('organization.context')
        ->name('organization-context.index');

    Route::post(
        '/organization-context/switch',
        [OrganizationContextController::class, 'switch']
    )->name('organization-context.switch');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
