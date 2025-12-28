<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientsController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\DisclosuresController;
use App\Http\Controllers\PackagingController;
use App\Http\Controllers\OperationsController;

Route::get('/patients', [PatientsController::class, 'index']);
Route::post('/patients', [PatientsController::class, 'store']);
Route::patch('/patients/{patient}', [PatientsController::class, 'update']);

Route::get('/inventory', [InventoryController::class, 'index']);
Route::post('/inventory', [InventoryController::class, 'store']);
Route::patch('/inventory/{item}', [InventoryController::class, 'update']);

Route::get('/billing', [BillingController::class, 'index']);
Route::post('/billing', [BillingController::class, 'store']);
Route::patch('/billing/{record}', [BillingController::class, 'update']);

Route::get('/training', [TrainingController::class, 'index']);
Route::post('/training', [TrainingController::class, 'store']);
Route::patch('/training/{item}', [TrainingController::class, 'update']);

Route::get('/disclosures', [DisclosuresController::class, 'index']);
Route::post('/disclosures', [DisclosuresController::class, 'store']);

Route::get('/packaging', [PackagingController::class, 'index']);
Route::post('/packaging', [PackagingController::class, 'store']);

Route::get('/operations', [OperationsController::class, 'index']);
Route::post('/operations', [OperationsController::class, 'store']);
