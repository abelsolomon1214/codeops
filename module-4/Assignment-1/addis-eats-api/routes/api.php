<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DishController;
use App\Http\Controllers\RestaurantController;

Route::prefix('v1')->group(function () {
    Route::apiResource('dishes', DishController::class)
        ->whereNumber('dish');

    Route::apiResource('restaurants', RestaurantController::class)
        ->where(['restaurant'=>'[a-z0-9-]+']);
});