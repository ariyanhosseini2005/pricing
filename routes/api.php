<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PricingController;

Route::post('/calculate-price', [PricingController::class, 'calculate']);
