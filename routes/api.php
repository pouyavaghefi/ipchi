<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IpInfoApiController;

/*
|--------------------------------------------------------------------------|
API Routes
|--------------------------------------------------------------------------||
Here is where you can register API routes for your application.
These| routes are loaded by the RouteServiceProvider within a group which|
is assigned the "api" middleware group. Enjoy building your API!|
*/

Route::group(['prefix' => 'info'], function(){
    // Route::post('/{input?}', [IpInfoApiController::class, 'getInfo'])->name('client.info.get');
    Route::get('/{input}', [IpInfoApiController::class, 'getInfo'])->name('client.info.getMethod');
});