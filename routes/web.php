<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\startController;

Route::get('/wel', function () {
    return view('welcome');
});
Route::post('a',[startController::class,'first']);
Route::get('dis',[startController::class,'display']);
Route::get('del/{id}',[startController::class,'delete']);
Route::get('up/{id}',[startController::class,'update']);

Route::post('up2/{id}',[startController::class,'update2']);

