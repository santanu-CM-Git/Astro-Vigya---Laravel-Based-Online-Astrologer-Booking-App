<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AdminAuthenticationRedirect;
use App\Http\Controllers\Web\{LoginController, AdminController, AstrologerController};
use App\Http\Controllers\Web\SpecializationController;
use App\Http\Controllers\Web\Document\DocumentController;
use App\Http\Controllers\Web\OnlneStrore\OnlineStroreController;
use App\Http\Controllers\Web\Course\CourseController;
use App\Http\Controllers\Web\Puja\PujaController;
use App\Http\Controllers\Web\Booking\BookingController;
use App\Http\Controllers\Web\Horoscope\HoroscopeController;
use App\Http\Controllers\Web\Wallet\WalletController;
use App\Http\Controllers\Web\PlateForm\PlateFormFeesController;
use App\Http\Controllers\Web\YearOfExprience\YearOfExprienceController;
use App\Http\Controllers\Web\Language\Languages;
use App\Http\Controllers\Web\Withdrawal\WithdrawalController;
use App\Http\Middleware\admin;
// Auth::routes();

require base_path('routes/admin.php');

Route::get('/',function(){
    return redirect()->route('login.page');
});

Route::get('/login',function(){
    return redirect()->route('login.page');
})->name('login');


Route::any('delete-account', function () {
    return view('delete_acc'); // resources/views/delete_acc.blade.php
})->name('acc.del');


