<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('categories', [BusinessController::class,'index'])->name('api.v1.categories.index');
 Route::post('categories', [BusinessController::class,'store'])->name('api.v1.categories.store');
 Route::get('categories/{category}', [BusinessController::class,'show'])->name('api.v1.categories.show');
