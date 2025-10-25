<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\GuestRegisterController;
use App\Http\Controllers\GuestLoginController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ServiceTwoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[FrontendController::class, 'index'])->name('home');
Route::get('/servicehome/{id}',[FrontendController::class, 'servicehome'])->name('service.home');


//Guest Register
Route::get('/guest/register', [GuestRegisterController::class, 'guest_register'])->name('guest.register');
Route::get('/guest/login', [GuestRegisterController::class, 'guest_login'])->name('guest.login');
Route::post('/guest/store', [GuestRegisterController::class, 'guest_store'])->name('guest.store');

//Guest Login
Route::post('/guest/login/request', [GuestLoginController::class, 'guest_login_req'])->name('guest.login.req');
Route::get('/guest/logout', [GuestLoginController::class, 'guest_logout'])->name('guest.logout');


//Reset Password
Route::get('/guest/pass/reset/req', [GuestController::class, 'pass_reset_req'])->name('guest.pass.reset.req');
Route::post('/guest/pass/reset/req/send', [GuestController::class, 'pass_reset_req_send'])->name('guest.pass.reset.req.send');
Route::get('/guest/pass/reset/form/{token}', [GuestController::class, 'pass_reset_form'])->name('guest.pass.reset.form');
Route::post('/guest/pass/reset', [GuestController::class, 'guest_pass_reset'])->name('guest.pass.reset');


//Email Verify
Route::get('/verify/mail/confirm/{token}', [GuestRegisterController::class, 'verify_mail'])->name('verify.mail.confirm');
Route::get('/verify/mail/req', [GuestRegisterController::class, 'mail_verify_req'])->name('mail.verify.req');
Route::post('/verify/mail/again', [GuestRegisterController::class, 'mail_verify_again'])->name('mail.verify.again');



Route::middleware(['auth:sanctum',config('jetstream.auth_session'),'verified'])->group(function () {

    Route::get('/dashboard',[DashboardController::class, 'dashboard'])->name('dashboard');

    //add service

    Route::get('/service',[ServiceController::class,'index'])->name('service');
    Route::post('/service',[ServiceController::class,'saveService'])->name('service');
    Route::get('/manage/service',[ServiceController::class,'manageService'])->name('manage.service');
    Route::get('/status/{id}',[ServiceController::class,'status'])->name('status');
    Route::post('/delete',[ServiceController::class,'serviceDelete'])->name('delete');
    Route::get('/edit/{id}',[ServiceController::class,'serviceEdit'])->name('edit');


    //add service two

    Route::get('/service/two',[ServiceTwoController::class,'indexTwo'])->name('service.two');
    Route::post('/service/two',[ServiceTwoController::class,'saveServiceTwo'])->name('service.two');
    Route::get('/manage/service/two',[ServiceTwoController::class,'manageServiceTwo'])->name('manage.service.two');
    Route::get('/status/two/{id}',[ServiceTwoController::class,'statusTwo'])->name('status.two');
    Route::post('/delete/two',[ServiceTwoController::class,'serviceDeleteTwo'])->name('delete.two');
    Route::get('/edit/two/{id}',[ServiceTwoController::class,'serviceEditTwo'])->name('edit.two');


});
