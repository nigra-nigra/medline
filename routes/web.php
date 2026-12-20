<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'patient'])->group(function () {
    Route::livewire('appointment', 'pages::appointment.create')->name('appointment.create');

    Route::livewire('appointments', 'pages::appointment.index')->name('appointment.index');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::livewire('admin/records', 'pages::admin.records')->name('admin.records');
});

require __DIR__.'/settings.php';