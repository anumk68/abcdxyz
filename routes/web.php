<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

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



Route::get('register', [AuthController::class, 'register'])->name('register');
Route::post('register-store', [AuthController::class, 'register_store'])->name('register.store');
Route::get('register-otp-verify-screen', [AuthController::class, 'register_otp_verify_screen'])->name('register.otp_verify_screen');
Route::post('register-resend-otp', [AuthController::class, 'register_resend_otp'])->name('register.resend_otp');
Route::post('register-otp-verify', [AuthController::class, 'register_otp_verify'])->name('register.otp_verify');
Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'login_authenticate'])->name('login.authenticate');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['admin_auth'])->group(function () {
    // Route::get('dashboard/{adminName}', [AdminController::class, 'index'])->name('dashboard');
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('domains-create', [AdminController::class, 'domains_create'])->name('domains.create');
    Route::post('domains-store', [AdminController::class, 'domains_store'])->name('domains.store');
    Route::get('domains-scan', [AdminController::class, 'domains_scan'])->name('domains.scan');
    Route::get('all-domains', [AdminController::class, 'all_domains'])->name('all.domains');
    Route::get('domain-destroy/{id}', [AdminController::class, 'domain_destroy'])->name('domains.destroy');
    Route::any('/domains/{id}/update-date', [AdminController::class, 'updateDate'])->name('update.domain.date');
    Route::post('/domains/send-mail', [AdminController::class, 'sendMail'])->name('domains.sendMail');
    Route::get('setting', [AdminController::class, 'setting'])->name('setting');
    Route::get('notification-emails', [AdminController::class, 'notification_emails'])->name('notification.emails.index');
    Route::get('notification-emails-destroy/{id}', [AdminController::class, 'notification_emails_destroy'])->name('notification.emails.destroy');
    Route::post('expiration-emails-update', [AdminController::class, 'expiration_emails_update'])->name('expiration_emails.update');

    //toggle route
    Route::post('/settings/toggle-auto-email', [AdminController::class, 'toggleAutoEmail'])
    ->name('settings.toggleAutoEmail');
});







