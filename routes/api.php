<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ServiceController;

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');**/

Route::prefix('v1')->group(function(){

   Route::prefix('auth')->controller(AuthController::class)->group(function(){
      Route::post('','login')->name('api.v1.auth.login');
      Route::delete('','logout')->name('api.v1.auth.logout');
   });

Route::prefix('customers')->controller(CustomerController::class)->group(function(){

    Route::get('','index')->name('api.v1.customer.index');
    Route::post('','create')->name('api.v1.customer.create');
    Route::prefix('{customer_id}')->group(function(){
       Route::get('','read')->name('api.v1.customer.read');
       Route::patch('','update')->name('api.v1.customer.update');
       Route::delete('','delete')->name('api.v1.customer.delete');
    
   });
  });

  
Route::prefix('services')->controller(ServiceController::class)->group(function(){

    Route::get('','index')->name('api.v1.service.index');
    Route::post('','create')->name('api.v1.service.create');
    Route::prefix('{service_id}')->group(function(){
       Route::get('','read')->name('api.v1.service.read');
       Route::patch('','update')->name('api.v1.service.update');
       Route::delete('','delete')->name('api.v1.service.delete');
    
   });
  });
});
