<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Manager\PassengerController;
use App\Http\Controllers\Manager\DriverController;
use App\Http\Controllers\Manager\VehicleController;
use App\Http\Controllers\Manager\TransitRouteController;
use App\Http\Controllers\Manager\ScheduleController;
use App\Http\Controllers\Commuter\BookingController;
use App\Http\Controllers\Manager\SubscriptionPlanController;
use App\Http\Controllers\Commuter\SubscriptionController;
use App\Http\Controllers\Commuter\FeedbackController as CommuterFeedbackController;
use App\Http\Controllers\Manager\FeedbackController as ManagerFeedbackController;
use App\Http\Controllers\Manager\ReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        // Manager Dashboard
        Route::get('/dashboard', [DashboardController::class, 'manager'])
            ->name('dashboard');

        // Existing management modules
        Route::resource('passengers', PassengerController::class)->except(['show']);
        Route::resource('drivers', DriverController::class)->except(['show']);
        Route::resource('vehicles', VehicleController::class)->except(['show']);
        Route::resource('routes', TransitRouteController::class)->except(['show']);
        Route::resource('schedules', ScheduleController::class)->except(['show']);

        // Batch 8 - Subscription Plans
        Route::resource('subscription-plans', SubscriptionPlanController::class)
            ->except(['show']);

        
        Route::get('/feedback', [ManagerFeedbackController::class, 'index'])
            ->name('feedback.index');

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
    });

Route::middleware(['auth', 'role:commuter'])
    ->prefix('commuter')
    ->name('commuter.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'commuter'])
            ->name('dashboard');

        Route::get('/journeys', [BookingController::class, 'index'])
            ->name('bookings.index');

        Route::post('/journeys/{schedule}/book', [BookingController::class, 'store'])
            ->name('bookings.store');

        Route::get('/my-bookings', [BookingController::class, 'myBookings'])
            ->name('bookings.my');

        Route::patch('/my-bookings/{booking}/cancel', [BookingController::class, 'cancel'])
            ->name('bookings.cancel');

        // Batch 8 - Subscription Management

        Route::get('/subscriptions', [SubscriptionController::class, 'index'])
            ->name('subscriptions.index');

        Route::post('/subscriptions/{subscription_plan}/subscribe',
            [SubscriptionController::class, 'subscribe'])
            ->name('subscriptions.subscribe');

        Route::get('/my-subscriptions',
            [SubscriptionController::class, 'mySubscriptions'])
            ->name('subscriptions.my');

        
        Route::get('/feedback', [CommuterFeedbackController::class, 'index'])
            ->name('feedback.index');

        Route::post('/feedback/{booking}', [CommuterFeedbackController::class, 'store'])
            ->name('feedback.store');
    });
