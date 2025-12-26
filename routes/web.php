<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\Client\IpInfoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['as' => 'client.'], function(){
    Route::get('/', [ClientController::class, 'index'])->name('index');
    
    Route::group(['as' => 'info.', 'prefix' => 'info','middleware' => 'bot','scheme' => 'https'], function(){
        Route::post('/{input?}', [IpInfoController::class, 'getInfo'])->name('get');
        Route::get('/{input}', [IpInfoController::class, 'getInfo'])->name('getMethod');
    });
});

// Route::get('/temporary-route', function () {
//    if (app()->environment('local') || Auth::check()) {
//        \Artisan::call('route:list');
//        return '<pre>' . \Artisan::output() . '</pre>';
//    } else {
//        abort(403, 'Unauthorized.');
//    }
// });

// Route::get('/vendor-publish', function () {
//     if (app()->environment('local') || Auth::check()) {
//        \Artisan::call('php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"');
//     } else {
//         abort(403, 'Unauthorized.');
//     }
// });




