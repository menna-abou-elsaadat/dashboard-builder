<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('create-project', \App\Livewire\CreateProject::class)
    ->middleware(['auth', 'verified'])
    ->name('create-project');
    
Route::get('projects', \App\Livewire\Projects::class)
    ->middleware(['auth', 'verified'])
    ->name('projects');

Route::get('projects/{projectId}', \App\Livewire\ShowProject::class)
    ->middleware(['auth', 'verified','ownsProject'])
    ->name('show-project');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
