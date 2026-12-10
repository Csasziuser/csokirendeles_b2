<?php

use App\Http\Controllers\ChocolateController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('chocolates',[ChocolateController::class, 'index']);
Route::post('chocolates',[ChocolateController::class, 'store']);

Route::apiResource('/orders',OrderController::class)->except(['show']);