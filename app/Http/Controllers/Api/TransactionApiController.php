<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class TransactionApiController extends Controller
{
    /**
     * Faire un dépôt dans son compte
     * POST /api/transactions/depot
     */
    public function depot(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'montant' => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        // Vérifier que l'utilisateur existe et a un compte
        $user = User::with('account')->find($request->user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        if (!$user->account) {
            return response()->json([
                'success' => false,
                'message' => 'L\'utilisateur n\'a pas de compte bancaire'
            ], 400);
        }

        // Utiliser une transaction DB pour garantir la cohérence
        DB::beginTransaction();
        
        try {
            // Créer la transaction de dépôt
            $transaction = Transaction::create([
                'montant' => $request->montant,
                'destination_iban' => $user->account->iban,
                'user_id' => $request->user_id,
                'type' => 'DEPOT',
                'date_transaction' => now(),
            ]);

            // Mettre à jour le solde du compte
            $account = $user->account;
            $account->solde = $account->solde + $request->montant;
            $account->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Dépôt effectué avec succès',
                'data' => [
                    'transaction' => $transaction,
                    'nouveau_solde' => $account->solde
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du dépôt',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Faire un transfert vers un contact
     * POST /api/transactions/transfert
     */
    public function transfert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'montant' => 'required|numeric|min:0.01',
            'destination_iban' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        // Vérifier que l'utilisateur existe et a un compte
        $user = User::with('account')->find($request->user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        if (!$user->account) {
            return response()->json([
                'success' => false,
                'message' => 'L\'utilisateur n\'a pas de compte bancaire'
            ], 400);
        }

        // Vérifier que le solde est suffisant
        if ($user->account->solde < $request->montant) {
            return response()->json([
                'success' => false,
                'message' => 'Solde insuffisant',
                'solde_actuel' => $user->account->solde,
                'montant_demande' => $request->montant
            ], 400);
        }

        // Utiliser une transaction DB pour garantir la cohérence
        DB::beginTransaction();
        
        try {
            // Créer la transaction de transfert avec montant négatif
            $transaction = Transaction::create([
                'montant' => -1 * $request->montant,
                'destination_iban' => $request->destination_iban,
                'user_id' => $request->user_id,
                'type' => 'TRANSFERT',
                'date_transaction' => now(),
            ]);

            // Mettre à jour le solde du compte
            $account = $user->account;
            $account->solde = $account->solde - $request->montant;
            $account->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transfert effectué avec succès',
                'data' => [
                    'transaction' => $transaction,
                    'nouveau_solde' => $account->solde
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du transfert',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer la liste des transactions par utilisateur et par type
     * GET /api/transactions/{user_id}/{type}
     */
    public function getTransactionsByUserAndType($user_id, $type)
    {
        // Vérifier que l'utilisateur existe
        $user = User::find($user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        // Valider le type
        $type = strtoupper($type);
        if (!in_array($type, ['DEPOT', 'TRANSFERT'])) {
            return response()->json([
                'success' => false,
                'message' => 'Type de transaction invalide. Utilisez "depot" ou "transfert"'
            ], 400);
        }

        $transactions = Transaction::where('user_id', $user_id)
            ->where('type', $type)
            ->orderBy('date_transaction', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $transactions,
            'count' => $transactions->count()
        ], 200);
    }

    /**
     * Récupérer le montant total des dépôts par utilisateur
     * GET /api/transactions/{user_id}/depot
     */
    public function getTotalDepots($user_id)
    {
        // Vérifier que l'utilisateur existe
        $user = User::find($user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        $totalDepots = Transaction::where('user_id', $user_id)
            ->where('type', 'DEPOT')
            ->sum('montant');

        $nombreDepots = Transaction::where('user_id', $user_id)
            ->where('type', 'DEPOT')
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'user_id' => $user_id,
                'total_depots' => $totalDepots,
                'nombre_depots' => $nombreDepots,
            ]
        ], 200);
    }

    /**
     * Récupérer le montant total des transferts par utilisateur
     * GET /api/transactions/{user_id}/transfert
     */
    public function getTotalTransferts($user_id)
    {
        // Vérifier que l'utilisateur existe
        $user = User::find($user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        // Les transferts sont stockés en négatif, donc on prend la valeur absolue
        $totalTransferts = abs(Transaction::where('user_id', $user_id)
            ->where('type', 'TRANSFERT')
            ->sum('montant'));

        $nombreTransferts = Transaction::where('user_id', $user_id)
            ->where('type', 'TRANSFERT')
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'user_id' => $user_id,
                'total_transferts' => $totalTransferts,
                'nombre_transferts' => $nombreTransferts,
            ]
        ], 200);
    }

    /**
     * Récupérer le solde d'un utilisateur
     * GET /api/transactions/{user_id}/solde
     */
    public function getSolde($user_id)
    {
        // Vérifier que l'utilisateur existe
        $user = User::with('account')->find($user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        if (!$user->account) {
            return response()->json([
                'success' => false,
                'message' => 'L\'utilisateur n\'a pas de compte bancaire'
            ], 404);
        }

        // Calcul des totaux pour informations supplémentaires
        $totalDepots = Transaction::where('user_id', $user_id)
            ->where('type', 'DEPOT')
            ->sum('montant');

        $totalTransferts = abs(Transaction::where('user_id', $user_id)
            ->where('type', 'TRANSFERT')
            ->sum('montant'));

        return response()->json([
            'success' => true,
            'data' => [
                'user_id' => $user_id,
                'solde_actuel' => $user->account->solde,
                'iban' => $user->account->iban,
                'total_depots' => $totalDepots,
                'total_transferts' => $totalTransferts,
            ]
        ], 200);
    }
}