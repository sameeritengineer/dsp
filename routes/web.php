<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Client\AuthController as ClientAuthController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\FaqController as ClientFaqController;
use App\Http\Controllers\Client\LeadController as ClientLeadController;
use App\Http\Controllers\Client\SettingsController;
use App\Http\Controllers\Client\ChooseUsController;
use App\Http\Controllers\Client\DoctorTemplateSettingsController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Client\PaymentController as ClientPaymentController;
use App\Http\Controllers\ClientAdmin\PaymentController as ClientAdminPaymentController;
use App\Http\Controllers\DoctorWebsiteController;
use App\Http\Controllers\Client\GalleryImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
});

Route::post('logout', [AdminAuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('clients', ClientController::class)->except(['show']);

    Route::get('clients/{client}/faqs', [FaqController::class, 'index'])->name('clients.faqs.index');
    Route::get('clients/{client}/faqs/create', [FaqController::class, 'create'])->name('clients.faqs.create');
    Route::post('clients/{client}/faqs', [FaqController::class, 'store'])->name('clients.faqs.store');
    Route::get('faqs/{faq}/edit', [FaqController::class, 'edit'])->name('faqs.edit');
    Route::put('faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
    Route::delete('faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

    Route::get('leads', [LeadController::class, 'index'])->name('leads.index');

    // Payment Management
    Route::resource('payments', PaymentController::class);
    Route::get('clients/{client}/payments', [PaymentController::class, 'clientPayments'])->name('payments.client-payments');
    Route::get('payments-analytics', [PaymentController::class, 'analytics'])->name('payments.analytics');
});

// Client Routes
Route::name('client.')->group(function () {
    Route::middleware('guest:client')->group(function () {
        Route::get('client/login', [ClientAuthController::class, 'showLoginForm'])->name('login');
        Route::post('client/login', [ClientAuthController::class, 'login'])->name('login.submit');
        Route::get('client/register', [ClientAuthController::class, 'showRegisterForm'])->name('register');
        Route::post('client/register', [ClientAuthController::class, 'register'])->name('register.submit');
    });

    Route::post('client/logout', [ClientAuthController::class, 'logout'])->middleware('auth:client')->name('logout');

    Route::middleware('auth:client')->prefix('client')->group(function () {
        Route::get('/', [ClientDashboardController::class, 'index'])->name('dashboard');
        Route::resource('faqs', ClientFaqController::class)->names('faqs');
        Route::resource('testimonials', \App\Http\Controllers\Client\TestimonialController::class)->names('testimonials');
        Route::resource('team-members', \App\Http\Controllers\Client\TeamMemberController::class)->names('team_members');
        Route::resource('leads', ClientLeadController::class)->only(['index'])->names('leads');
        
        Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('settings/change-password', [SettingsController::class, 'showChangePassword'])->name('settings.change-password');
        Route::put('settings/change-password', [SettingsController::class, 'updatePassword'])->name('settings.update-password');
        
        // Choose Us (separate section)
        Route::get('choose-us', [ChooseUsController::class, 'edit'])->name('choose_us.edit');
        Route::put('choose-us', [ChooseUsController::class, 'update'])->name('choose_us.update');

        // Client Payments
        Route::get('payments', [ClientPaymentController::class, 'index'])->name('payments.index');

        // Client Admin Routes (for admins managing multiple clients)
        Route::name('admin.')->prefix('admin')->group(function () {
            Route::get('payments', [ClientAdminPaymentController::class, 'index'])->name('payments.index');
            Route::get('payments/create', [ClientAdminPaymentController::class, 'create'])->name('payments.create');
            Route::post('payments', [ClientAdminPaymentController::class, 'store'])->name('payments.store');
            Route::get('payments/{payment}/edit', [ClientAdminPaymentController::class, 'edit'])->name('payments.edit');
            Route::put('payments/{payment}', [ClientAdminPaymentController::class, 'update'])->name('payments.update');
            Route::delete('payments/{payment}', [ClientAdminPaymentController::class, 'destroy'])->name('payments.destroy');
            Route::get('payments-analytics', [ClientAdminPaymentController::class, 'analytics'])->name('payments.analytics');
        });

        // Doctor Clinic Routes (for doctor client template)
        Route::name('doctor.')->prefix('doctor')->group(function () {
            Route::get('profile', [\App\Http\Controllers\Doctor\DoctorProfileController::class, 'edit'])->name('profile.edit');
            Route::put('profile', [\App\Http\Controllers\Doctor\DoctorProfileController::class, 'update'])->name('profile.update');

            Route::get('template-settings', [DoctorTemplateSettingsController::class, 'edit'])->name('template-settings.edit');
            Route::put('template-settings', [DoctorTemplateSettingsController::class, 'update'])->name('template-settings.update');

            Route::resource('services', \App\Http\Controllers\Doctor\DoctorServiceController::class)->names('services');
            Route::resource('timings', \App\Http\Controllers\Doctor\ClinicTimingController::class)->only(['index'])->names('timings');
            Route::put('timings/{day}', [\App\Http\Controllers\Doctor\ClinicTimingController::class, 'update'])->name('timings.update');
            
            Route::resource('appointments', \App\Http\Controllers\Doctor\AppointmentController::class)->only(['index', 'show'])->names('appointments');
            Route::put('appointments/{appointment}/status', [\App\Http\Controllers\Doctor\AppointmentController::class, 'updateStatus'])->name('appointments.update-status');
            Route::delete('appointments/{appointment}', [\App\Http\Controllers\Doctor\AppointmentController::class, 'destroy'])->name('appointments.destroy');
        });
    });
});

// Public Doctor Website
Route::get('/doctor/{apiKey}', [DoctorWebsiteController::class, 'show'])->name('doctor.website.show');
Route::post('/doctor/{apiKey}/appointment', [\App\Http\Controllers\DoctorWebsiteController::class, 'storeAppointment'])->name('doctor.website.appointment');

// Client gallery management (auth required)
Route::middleware(['auth:client'])->prefix('client')->name('client.')->group(function () {
    Route::resource('gallery', GalleryImageController::class)->except(['show']);
});
Route::get('/doctor/{apiKey}/slots/{date}', [\App\Http\Controllers\Doctor\AppointmentController::class, 'getAvailableSlots'])->name('doctor.website.slots');

// Wildcard client website route — must be LAST so it never swallows /client/login, /client/register, etc.
Route::get('/client/{apiKey}', [SiteController::class, 'show'])->name('client.show');
