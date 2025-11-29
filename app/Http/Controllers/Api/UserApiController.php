<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserApiController extends Controller
{
    /**
     * Inscrire un nouveau utilisateur
     * POST /api/users
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'active' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur créé avec succès',
            'data' => $user
        ], 201);
    }

    /**
     * Récupérer la liste des utilisateurs
     * GET /api/users
     */
    public function index()
    {
        $users = User::with(['account', 'contact'])->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ], 200);
    }

    /**
     * Récupérer un utilisateur par ID
     * GET /api/users/{id}
     */
    public function show($id)
    {
        $user = User::with(['account', 'contact', 'transactions'])->find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ], 200);
    }

    /**
     * Récupérer les utilisateurs par statut
     * GET /api/users/statut/{statut}
     */
    public function getUsersByStatut($statut)
    {
        // Convertir le statut en boolean
        $active = null;
        if (strtolower($statut) === 'actif' || $statut === '1' || strtolower($statut) === 'active') {
            $active = true;
        } elseif (strtolower($statut) === 'inactif' || $statut === '0' || strtolower($statut) === 'inactive') {
            $active = false;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Statut invalide. Utilisez "actif" ou "inactif"'
            ], 400);
        }

        $users = User::where('active', $active)->with(['account', 'contact'])->get();

        return response()->json([
            'success' => true,
            'data' => $users,
            'count' => $users->count()
        ], 200);
    }

    /**
     * Mettre à jour les informations d'un utilisateur
     * PUT /api/users/{id}
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'prenom' => 'sometimes|string|max:255',
            'nom' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->has('prenom')) {
            $user->prenom = $request->prenom;
        }
        if ($request->has('nom')) {
            $user->nom = $request->nom;
        }
        if ($request->has('email')) {
            $user->email = $request->email;
        }
        if ($request->has('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur mis à jour avec succès',
            'data' => $user
        ], 200);
    }

    /**
     * Activer ou désactiver un utilisateur
     * PUT /api/users/{id}/statut
     */
    public function updateStatut(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        // Si on active l'utilisateur et qu'il n'a pas de compte, on en crée un
        if ($request->active && !$user->account) {
            $iban = 'SN';
            for ($i = 0; $i < 13; $i++) {
                $iban .= random_int(0, 9);
            }

            $account = new Account();
            $account->iban = $iban;
            $account->user_id = $id;
            $account->solde = 0;
            $account->save();
        }

        $user->active = $request->active;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Statut de l\'utilisateur mis à jour avec succès',
            'data' => [
                'user' => $user,
                'account' => $user->account
            ]
        ], 200);
    }
}