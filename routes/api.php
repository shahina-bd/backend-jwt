<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ForgetPasswordController;
use App\Http\Controllers\Api\V1\InvoiceController;
use App\Http\Controllers\Api\V1\ResetPasswordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;





Route::get('apicheck', function(){
    return response()->json([
        'status' => 200,
        'message' => 'API is working'
    ]);
});



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::group([

    'middleware' => 'api',
    'prefix' => 'auth'

], function ($router) {

    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    // Route::post('logout', 'AuthController@logout');
    // Route::post('refresh', 'AuthController@refresh');
    // Route::post('me', 'AuthController@me');

});

/**
 * Reset link
 * Forget password 
 */
Route::post('forget-password', [ForgetPasswordController::class, 'sendResetLinkEmail']);
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.reset');


/**
 * Invoice Printing
 */
Route::get('invoice/print', [InvoiceController::class, 'print']);