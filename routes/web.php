<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CompanyController;

// Route::get('/', function () {
//     return view('login');
// });
Route::get('/', function () {
    return redirect()->route('login.form');
});

// Login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/otp/{id}', [LoginController::class, 'otpPage'])->name('otp.page');
Route::post('/otp/verify', [LoginController::class, 'verifyOtp'])->name('otp.verify');


// Protected dashboard (only for logged-in admin)
// Route::middleware(['admin.auth'])->group(function () {
//     Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
// });

// dashboard
Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');

// company register
// Route::get('/company_register', [LoginController::class, 'company_register'])->name('company_register');
Route::get('/company_register', [CompanyController::class, 'index'])->name('company.index');
Route::get('/company_register/data', [CompanyController::class, 'data'])->name('company.data');

// CRUD
Route::post('/company_register', [CompanyController::class, 'store'])->name('company.store');
Route::get('/company_register/add', [CompanyController::class, 'add'])->name('company.add');
// Route::get('/company_register/{id}', [CompanyController::class, 'show'])->name('company.show'); // optional detail
Route::get('/company_register/edit/{id}', [CompanyController::class, 'edit'])->name('company.edit');
Route::put('/company_register/{id}', [CompanyController::class, 'update'])->name('company.update');
Route::delete('/company_register/{id}', [CompanyController::class, 'destroy'])->name('company.destroy');

// Location endpoints (AJAX)
Route::get('/locations/countries', [CompanyController::class, 'countries'])->name('locations.countries');
Route::get('/locations/states/{countryId}', [CompanyController::class, 'states'])->name('locations.states');
Route::get('/locations/cities/{stateId}', [CompanyController::class, 'cities'])->name('locations.cities');
