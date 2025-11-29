<?php

use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\ContactApiController;
use App\Http\Controllers\Api\TransactionApiController;
use Illuminate\Support\Facades\Route;

// Routes pour la gestion des utilisateurs
Route::prefix('users')->group(function () {
    Route::post('/', [UserApiController::class, 'store']); // Inscrire un nouveau utilisateur
    Route::get('/', [UserApiController::class, 'index']); // Récupérer la liste des utilisateurs
    Route::get('/{id}', [UserApiController::class, 'show'])->where('id', '[0-9]+'); // Récupérer un utilisateur par ID
    Route::get('/{statut}', [UserApiController::class, 'getUsersByStatut']); // Récupérer les utilisateurs par statut (actif, inactif)
    Route::put('/{id}', [UserApiController::class, 'update']); // Mettre à jour un utilisateur
    Route::put('/{id}/statut', [UserApiController::class, 'updateStatut']); // Activer ou désactiver un utilisateur
});

// Routes pour la gestion des contacts
Route::prefix('contacts')->group(function () {
    Route::post('/', [ContactApiController::class, 'store']); // Ajouter un contact
    Route::get('/', [ContactApiController::class, 'index']); // Recuperer la liste des contacts
    Route::get('/{id}', [ContactApiController::class, 'show'])->where('id', '[0-9]+'); // Recuperer un contact
    Route::get('/user/{user_id}', [ContactApiController::class, 'getUserContacts']); // Recuperer la liste de contact d'un utilisateur donne
    Route::put('/{id}', [ContactApiController::class, 'update']); // Mettre a jour les informations d'un contact
    Route::delete('/{id}', [ContactApiController::class, 'destroy']); // Supprimer un contact
});

// Routes pour la gestion des transactions
Route::prefix('transactions')->group(function () {
    Route::post('/depot', [TransactionApiController::class, 'depot']); // Faire un dépôt
    Route::post('/transfert', [TransactionApiController::class, 'transfert']); // Faire un transfert
    Route::get('/{user_id}/{type}', [TransactionApiController::class, 'getTransactionsByUserAndType']); // Récupérer les transactions par utilisateur et type
    Route::get('/{user_id}/depot', [TransactionApiController::class, 'getTotalDepots']); // Récupérer le total des dépôts
    Route::get('/{user_id}/transfert', [TransactionApiController::class, 'getTotalTransferts']); // Récupérer le total des transferts
    Route::get('/{user_id}/solde', [TransactionApiController::class, 'getSolde']); // Récupérer le solde
});