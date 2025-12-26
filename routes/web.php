<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\user\ViewController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\PropertyController;




// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });



Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/properties/{id}/inquiry', [ViewController::class, 'inquiry'])
        ->name('properties.inquiry');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth','verified','role:admin'])->prefix('admin')->name('admin.')->group(function () {


     Route::get('/dashboard', [InquiryController::class, 'viewData'])
    ->name('dashboard');

    Route::resource('properties', PropertyController::class);

    Route::get('inquiries', [InquiryController::class, 'index'])
    ->name('inquiries.index');

Route::delete('inquiries/{id}', [InquiryController::class, 'destroy'])
    ->name('inquiries.destroy');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


});

 Route::get('/', function () {
        return view('properties.index');
    })->name('dashboard');


Route::get('/properties', [ViewController::class, 'index'])->name('properties');
Route::get('/', [ViewController::class, 'feature'])->name('properties.feature');
Route::get('/properties/{id}', [ViewController::class, 'show'])->name('properties.show');




require __DIR__.'/auth.php';
