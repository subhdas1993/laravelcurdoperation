<?php

use App\Http\Controllers\API\CrudOperationAPIController;
use App\Http\Controllers\CrudOperationAjaxController;
use App\Http\Controllers\CrudOperationNormalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('/');

// 2 Route::put or Route::prefix either way are correct
// Route::put('normalcrud/updateFname/{id}', [CrudOperationNormalController::class, 'updateFname'])->name('normalcrud.updateFname');
// Route::put('normalcrud/updateLname/{id}', [CrudOperationNormalController::class, 'updateLname'])->name('normalcrud.updateLname');

Route::prefix('normalcrud')->name('normalcrud.')->controller(CrudOperationNormalController::class)->group(function () {
    Route::put('updateFname/{detailsID}', 'updateFname')->name('updateFname');
    Route::put('updateLname/{detailsID}', 'updateLname')->name('updateLname');
});

Route::prefix('ajaxcrud')->name('ajaxcrud.')->controller(CrudOperationAjaxController::class)->group(function () {
    Route::put('updateFname/{detailsID}', 'updateFname')->name('updateFname');
    Route::put('updateLname/{detailsID}', 'updateLname')->name('updateLname');
});

Route::resource('normalcrud', CrudOperationNormalController::class);
Route::resource('ajaxcrud', CrudOperationAjaxController::class);
// Route::apiResource('apicrud', CrudOperationAPIController::class);