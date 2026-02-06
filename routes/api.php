<?php

use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\API\SellerApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/admin/login', [AdminApiController::class, 'adminLogin']);
Route::post('/sellers', [SellerApiController::class, 'store']);
Route::get('/sellers', [SellerApiController::class, 'index']);
Route::post('/seller/login', [SellerApiController::class, 'login']);
Route::post('/products', [SellerApiController::class, 'addProduct']);
Route::get('/products/{product}/pdf', [SellerApiController::class, 'productPdf']);
Route::delete('/seller/products/{id}', [SellerApiController::class, 'deleteProduct']);
