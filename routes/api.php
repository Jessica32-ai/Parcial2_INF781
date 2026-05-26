<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\DeliveryApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::middleware(['auth:sanctum', 'permission:ver productos,api'])
    ->get('/products', [ProductApiController::class, 'index']);

Route::middleware(['auth:sanctum', 'permission:confirmar entrega,api'])
    ->post('/deliveries/{id}/confirm', [DeliveryApiController::class, 'confirm']);