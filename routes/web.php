<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriptionReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/reports', function () {
    return view('reports');
});

Route::post('/reports/export', [SubscriptionReportController::class, 'getCreditReports']);
