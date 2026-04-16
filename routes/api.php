<?php

use Illuminate\Http\Request;
use App\Http\Controllers\MakananController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthenticationController;

Route::get('/makanan', [MakananController::class, 'index'])->middleware(['auth:sanctum']);
Route::get('/makanan/{id}', [MakananController::class, 'show'])->middleware(['auth:sanctum']);
Route::post('/makanan', [MakananController::class, 'store'])->middleware(['auth:sanctum']);
Route::put('/makanan/{id}', [MakananController::class, 'update'])->middleware(['auth:sanctum']);
Route::delete('/makanan/{id}', [MakananController::class, 'destroy'])->middleware(['auth:sanctum']);

Route::get('/orders', [OrderController::class, 'index'])->middleware(['auth:sanctum']);
Route::get('/orders/{id}', [OrderController::class, 'show'])->middleware(['auth:sanctum']);

Route::post('/login', [AuthenticationController::class, 'login']);
Route::get('/logout', [AuthenticationController::class, 'logout'])->middleware(['auth:sanctum']);
