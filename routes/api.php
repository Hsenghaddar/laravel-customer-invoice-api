<?php

use App\Http\Controllers\api\V1\CustomerController;
use App\Http\Controllers\api\V1\InvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// All routes here are automatically prefixed with "/api" which means to access customers for example the url should be /api/costomers
//we can also add another prefix /api/v1/...
Route::group(["prefix"=>"v1","middleware"=>"auth:sanctum"],function(){//Protects route, allowing only users authenticated with Sanctum API tokens
    Route::post("invoices/bulk",[InvoiceController::class,"bulkStore"]);
    //apiResource same as Resource but we exclude the create and edit routes
    Route::apiResource("customers",CustomerController::class);
    Route::apiResource("invoices",InvoiceController::class);
});