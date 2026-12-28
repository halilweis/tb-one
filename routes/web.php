<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


    // if (app()->environment('local')) {
    //     Route::get('/organization-context-test', function () {
    //         $context = app(
    //             \App\Modules\Organization\Services\OrganizationContext::class
    //         );

    //         return response()->json([
    //             'user' => auth()->user()->name,

    //             'organization_id' => $context->id(),

    //             'organization' => $context->get()?->name,

    //             'roles' => auth()->user()->getRoleNames(),

    //             'permissions_count' => auth()->user()
    //                 ->getAllPermissions()
    //                 ->count(),
    //         ]);
    //     })->middleware([
    //         'auth',
    //         'organization.context',
    //     ]);
    // }

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
