<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\resumeController;
use App\Http\Controllers\contactFormController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/download-cv',[resumeController::class,'download']);
Route::post('/contact-form',[contactFormController::class,'submit'])->name('contactForm');