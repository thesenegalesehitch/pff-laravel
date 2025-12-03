<?php

use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\ContactApiController;
use App\Http\Controllers\Api\TransactionApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->group(function () {
    Route::post('/', [UserApiController::class, 'store']);
    Route::get('/', [UserApiController::class, 'index']);
    Route::get('/{id}', [UserApiController::class, 'show'])->where('id', '[0-9]+');
    Route::get('/{statut}', [UserApiController::class, 'getUsersByStatut']);
    Route::put('/{id}', [UserApiController::class, 'update']);
    Route::put('/{id}/statut', [UserApiController::class, 'updateStatut']);
});

Route::prefix('contacts')->group(function () {
    Route::post('/', [ContactApiController::class, 'store']);
    Route::get('/', [ContactApiController::class, 'index']);
    Route::get('/{id}', [ContactApiController::class, 'show'])->where('id', '[0-9]+');
    Route::get('/user/{user_id}', [ContactApiController::class, 'getUserContacts']);
    Route::put('/{id}', [ContactApiController::class, 'update']);
    Route::delete('/{id}', [ContactApiController::class, 'destroy']);
});

Route::prefix('transactions')->group(function () {
    Route::post('/depot', [TransactionApiController::class, 'depot']);
    Route::post('/transfert', [TransactionApiController::class, 'transfert']);
    Route::get('/{user_id}/depot', [TransactionApiController::class, 'getTotalDepots']);
    Route::get('/{user_id}/transfert', [TransactionApiController::class, 'getTotalTransferts']);
    Route::get('/{user_id}/solde', [TransactionApiController::class, 'getSolde']);
    Route::get('/{user_id}/{type}', [TransactionApiController::class, 'getTransactionsByUserAndType']);
});