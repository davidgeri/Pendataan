<?php

use App\Http\Controllers\DataJemaatController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\JemaatPublicController;
use App\Http\Controllers\ExcelExportController;

Route::get('/', function () {
    return view('public.index'); // Adjust the path if needed
})->name('landing');


Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', function () {
        return "Welcome, Admin!";
    });
    // Route::get('/data-jemaat', [App\Http\Controllers\DataJemaatController::class, 'index'])->name('data-jemaat');
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login'); // Redirect to login
    })->name('logout');

    Route::get('/data-jemaat/search', [DataJemaatController::class, 'search'])->name('data-jemaat.search');

    // Jemaat 
    Route::get('/data-jemaat/filter', [DataJemaatController::class, 'filter'])->name('data-jemaat.filter');
    Route::get('/data-jemaat', [DataJemaatController::class, 'index'])->name('data-jemaat.index');
    Route::get('/data-jemaat/create', [DataJemaatController::class, 'create'])->name('data-jemaat.create');
    Route::post('/data-jemaat/store', [DataJemaatController::class, 'store'])->name('data-jemaat.store');
    Route::get('/data-jemaat/{id}/edit', [DataJemaatController::class, 'edit'])->name('data-jemaat.edit');
    Route::put('/data-jemaat/{id}', [DataJemaatController::class, 'update'])->name('data-jemaat.update');
    Route::delete('/data-jemaat/{id}', [DataJemaatController::class, 'destroy'])->name('jemaat.destroy');
    Route::get('/data-jemaat/{id}', [DataJemaatController::class, 'show'])->name('data-jemaat.show');
    Route::get('/export-jemaat', [ExcelExportController::class, 'exportJemaat'])->name('export.jemaat');

});

Route::get('/finish-input', function () {
    return view('public.finish-input');
})->name('finish-input');


Route::get('/form-jemaat', [JemaatPublicController::class, 'create'])->name('form-jemaat');
Route::post('/form-jemaat', [JemaatPublicController::class, 'store'])->name('form-jemaat.store');

