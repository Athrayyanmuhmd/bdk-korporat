<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;

// Home
Route::get('/', [PageController::class, 'home'])->name('home');

// About
Route::get('/about', [PageController::class, 'about'])->name('about');

// Service
Route::get('/services', [PageController::class, 'service'])->name('service');
Route::get('/services/detail', [PageController::class, 'serviceSingle'])->name('service.single');

// Project / Portfolio
Route::get('/portfolio', [PageController::class, 'project'])->name('project');
Route::get('/portfolio/detail', [PageController::class, 'projectSingle'])->name('project.single');

// Blog
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/detail', [PageController::class, 'blogSingle'])->name('blog.single');

// Team
Route::get('/team', [PageController::class, 'team'])->name('team');

// Pricing
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
