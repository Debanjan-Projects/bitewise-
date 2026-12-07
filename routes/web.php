<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\AiRecipeAgentController;
use App\Http\Controllers\Contributor\ContributorDashboardController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\DietPlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\Seeker\SeekerDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes');
Route::get('/diet-plans', [DietPlanController::class, 'index'])->name('diet-plans');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::post('/ai-agent/chat', [AiRecipeAgentController::class, 'chat'])->name('ai-agent.chat');

Route::get('/dashboard', [SeekerDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Seeker Routes
Route::middleware(['auth'])->prefix('seeker')->name('seeker.')->group(function () {
    Route::get('/dashboard', [SeekerDashboardController::class, 'index'])->name('dashboard');
});

// Contributor Routes
Route::middleware(['auth'])->prefix('contributor')->name('contributor.')->group(function () {
    Route::get('/dashboard', [ContributorDashboardController::class, 'index'])->name('dashboard');
});

// Admin Routes (SRS Section 7 - FR-ADM-1 to FR-ADM-6)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/data', [AdminDashboardController::class, 'getData'])->name('api.data');
    Route::post('/api/requests/{id}/approve', [AdminDashboardController::class, 'approveRequest'])->name('api.requests.approve');
    Route::post('/api/requests/{id}/reject', [AdminDashboardController::class, 'rejectRequest'])->name('api.requests.reject');
    Route::post('/api/contributors/{id}/suspend', [AdminDashboardController::class, 'suspendContributor'])->name('api.contributors.suspend');
    Route::post('/api/contributors/{id}/reactivate', [AdminDashboardController::class, 'reactivateContributor'])->name('api.contributors.reactivate');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
