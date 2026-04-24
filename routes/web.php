<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProjectController; 
use App\Http\Controllers\ToolController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExpertiseController;
use App\Http\Controllers\AboutSectionController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HeroSectionController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SocialLinksController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard'); 
    }

    $projects = \App\Models\Project::all();
    return view('welcome', compact('projects')); 
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [OrderController::class, 'dashboard'])
        ->name('dashboard');

    Route::middleware(['admin.access'])->group(function () {
    Route::resource('projects', ProjectController::class);
    Route::resource('experiences', ExperienceController::class);
    Route::resource('tools', ToolController::class);
    Route::resource('abouts', AboutSectionController::class);
    Route::resource('heros', HeroSectionController::class);
    Route::resource('contacts', ContactController::class);
    Route::resource('expertises', ExpertiseController::class);
    Route::resource('socials', SocialLinksController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::resource('users', UserManagementController::class);
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('orders.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
