<?php

use App\Http\Controllers\DishController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function () {
    Route::apiResource('dishes', DishController::class)
        ->whereNumber('dish');

    Route::apiResource('restaurants', RestaurantController::class)
        ->where(['restaurant' => '[a-z0-9-]+']);
});
