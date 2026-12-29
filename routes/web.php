<?php

use App\Http\Controllers\AchievementsController;
use App\Http\Controllers\AthletesDirectoryController;
use App\Http\Controllers\CoachingController;
use App\Http\Controllers\FacilitiesController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\SportsDirectoryController;
use App\Http\Controllers\YouthOrganizationsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/cabang-olahraga', [SportsDirectoryController::class, 'index'])->name('sports.index');
Route::get('/direktori-atlet', [AthletesDirectoryController::class, 'index'])->name('athletes.index');
Route::get('/prestasi-olahraga', [AchievementsController::class, 'index'])->name('achievements.index');
Route::get('/organisasi-kepemudaan', [YouthOrganizationsController::class, 'index'])->name('youth.index');
Route::get('/pembinaan-olahraga', [CoachingController::class, 'index'])->name('coaching.index');
Route::get('/sarana-prasarana', [FacilitiesController::class, 'index'])->name('facilities.index');
