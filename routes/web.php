<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/admin.php';

// Public client feedback & delivery log (no auth — shareable live URL).
Route::view('/feedback', 'feedback.index')->name('feedback');

// Bangla user manual (no auth — readable live URL).
Route::view('/manual', 'manual.index')->name('manual');

Route::get('/test', function () {
    return view('test');
});
Route::get('/component', function () {
    return view('admin.component-example');
});

Route::middleware(['auth:web', 'check-permission'])->group(function () {
    Route::get('/storage-link', function () {
        Artisan::call('storage:link');
        return redirect()->back()->with('success', 'Storage link created successfully.');
    })->name('storage-link');
});
