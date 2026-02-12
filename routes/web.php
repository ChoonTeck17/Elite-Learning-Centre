<?php

use Illuminate\Support\Facades\Route;
use App\Models\Program;
use App\Http\Controllers\EnquiryController;


Route::get('/', function () {return view('home');})->name('home');
Route::get('/programs', function () {
    $programs = Program::where('status', true)
        ->orderBy('name')
        ->get();

    return view('programs', [
        'programs' => $programs
    ]);})->name('programs');
Route::get('/about', function () {return view('about');})->name('about');
Route::get('/faq', function () {return view('faq');})->name('faq');
Route::get('/contact', function () {return view('contact');})->name('contact');
Route::get('/enrollment', function () {return view('enrollment');})->name('enrollment');

// Route::post('/enquiry', [EnquiryController::class, 'storeEnquiries'])->name('enquiry.storeEnquiries');