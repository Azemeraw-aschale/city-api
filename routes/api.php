<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CityController;

Route::apiResource('cities', CityController::class);
