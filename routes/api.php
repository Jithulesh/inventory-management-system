<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\DashboardController;

Route::prefix('v1')
    ->middleware('api.token')
    ->group(function () {

        Route::get(
            '/products',
            [ProductController::class, 'index']
        );

        Route::get(
            '/orders',
            [OrderController::class, 'index']
        );

        Route::post(
            '/orders',
            [OrderController::class, 'store']
        )->middleware('throttle:10,1');

        Route::get(
            '/orders/summary',
            [DashboardController::class, 'orderSummary']
        );

        Route::get(
            '/dashboard/summary',
            [DashboardController::class, 'summary']
        );

    });
