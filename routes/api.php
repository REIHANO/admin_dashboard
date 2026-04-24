<?php


use App\Http\Controllers\ProjectController; 
//use App\Http\Controllers\Api\PortofolioController; 
use App\Http\Controllers\ExperienceController; 
use App\Http\Controllers\ExpertiseController; 
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\HeroSectionController;
use App\Http\Controllers\SocialLinksController;
use App\Http\Controllers\AboutSectionController;
use Illuminate\Support\Facades\Route;


//Route::get('/portofolio-data', [PortofolioController::class, 'index']);
Route::get('/abouts', [AboutSectionController::class, 'index']);
Route::get('/tools', [ToolController::class, 'index']);
Route::get('/heros', [HeroSectionController::class, 'index']);
Route::get('/socials', [SocialLinksController::class, 'index']);
Route::get('/contacts', [ContactController::class, 'index']);
Route::get('/expertises', [ExpertiseController::class, 'index']);
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/experiences', [ExperienceController::class, 'index']);