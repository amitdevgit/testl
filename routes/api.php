<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\UserController;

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

// Route::middleware('auth:sanctum')->gruop(function () {

// });

Route::get('/ping', function() {

    $user = DB::table('users')->get();

    return response()->json([
        'data' => $user
    ]);
});

Route::controller(UserController::class)->group(function () {
    Route::post('/login', 'login');
});


Route::post('/register', [UserController::class, 'register']);
// Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/getUser', [UserController::class, 'getUser']);
    Route::post('/logout', [UserController::class, 'logout']);
    Route::post('/product', [UserController::class, 'product']);
    Route::get('/productlist', [UserController::class, 'productList']);
    Route::delete('deleteProduct/{id}', [UserController::class, 'deleteProduct']);

});