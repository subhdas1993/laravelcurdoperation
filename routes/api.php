<?php

use App\Http\Controllers\API\CrudOperationAPIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('apicrud')->name('apicrud.')->controller(CrudOperationAPIController::class)->group(function () {
    Route::put('updateFname/{detailsID}', 'updateFname')->name('updateFname');
    Route::put('updateLname/{detailsID}', 'updateLname')->name('updateLname');
});

Route::apiResource('apicrud', CrudOperationAPIController::class);