<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return redirect()->route(auth()->user()->isAdmin() ? 'admin.repairs' : 'repairs.create');
})->name('home');

Route::middleware(['auth', 'employee'])->group(function () {
    Route::get('dashboard', fn () => redirect()->route('repairs.index'))->name('dashboard');
    Route::livewire('repairs', 'pages::repairs.index')->name('repairs.index');
    Route::livewire('repairs/create', 'pages::repairs.create')->name('repairs.create');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::livewire('admin/repairs', 'pages::admin.repairs')->name('admin.repairs');
});

require __DIR__.'/settings.php';
