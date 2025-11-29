<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactApiController extends Controller
{
    /**
     * Ajouter un contact
     * POST /api/contacts
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'iban' => 'required|string|max:255',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        // Vérifier que l'utilisateur existe
        $user = User::find($request->user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        $contact = Contact::create([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'iban' => $request->iban,
            'user_id' => $request->user_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Contact créé avec succès',
            'data' => $contact
        ], 201);
    }

    /**
     * Récupérer la liste des contacts
     * GET /api/contacts
     */
    public function index()
    {
        $contacts = Contact::with('user')->get();

        return response()->json([
            'success' => true,
            'data' => $contacts
        ], 200);
    }

    /**
     * Récupérer un contact par ID
     * GET /api/contacts/{id}
     */
    public function show($id)
    {
        $contact = Contact::with('user')->find($id);

        if (!$contact) {
            return response()->json([
                'success' => false,
                'message' => 'Contact non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $contact
        ], 200);
    }

    /**
     * Récupérer la liste de contact d'un utilisateur donné
     * GET /api/contacts/user/{user_id}
     */
    public function getUserContacts($user_id)
    {
        // Vérifier que l'utilisateur existe
        $user = User::find($user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        $contacts = Contact::where('user_id', $user_id)->get();

        return response()->json([
            'success' => true,
            'data' => $contacts,
            'count' => $contacts->count()
        ], 200);
    }

    /**
     * Mettre à jour les informations d'un contact
     * PUT /api/contacts/{id}
     */
    public function update(Request $request, $id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json([
                'success' => false,
                'message' => 'Contact non trouvé'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'prenom' => 'sometimes|string|max:255',
            'nom' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255',
            'iban' => 'sometimes|string|max:255',
            'user_id' => 'sometimes|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->has('prenom')) {
            $contact->prenom = $request->prenom;
        }
        if ($request->has('nom')) {
            $contact->nom = $request->nom;
        }
        if ($request->has('email')) {
            $contact->email = $request->email;
        }
        if ($request->has('iban')) {
            $contact->iban = $request->iban;
        }
        if ($request->has('user_id')) {
            // Vérifier que le nouvel utilisateur existe
            $user = User::find($request->user_id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non trouvé'
                ], 404);
            }
            $contact->user_id = $request->user_id;
        }

        $contact->save();

        return response()->json([
            'success' => true,
            'message' => 'Contact mis à jour avec succès',
            'data' => $contact
        ], 200);
    }

    /**
     * Supprimer un contact
     * DELETE /api/contacts/{id}
     */
    public function destroy($id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json([
                'success' => false,
                'message' => 'Contact non trouvé'
            ], 404);
        }

        $contact->delete();

        return response()->json([
            'success' => true,
            'message' => 'Contact supprimé avec succès'
        ], 200);
    }
}