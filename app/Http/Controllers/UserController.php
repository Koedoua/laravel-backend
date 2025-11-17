<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Quartier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Lister tous les utilisateurs
    public function index()
    {
        return response()->json(User::with('quartierRelation')->get(), 200);
    }

    // Détails d’un utilisateur
    public function show($id)
    {
        $user = User::with('quartierRelation')->find($id);
        if (!$user) return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        return response()->json($user, 200);
    }

    // Créer un utilisateur
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:citoyen,responsable,brigade',
            'telephone' => 'nullable|string|max:20',
            'quartier' => 'nullable|string|max:255', // string saisi par l’utilisateur
        ]);

        $validated['password'] = Hash::make($validated['password']);

        // Créer ou récupérer le quartier dans la table quartiers
        if (!empty($validated['quartier'])) {
            Quartier::firstOrCreate(['nom' => $validated['quartier']]);
        }

        $user = User::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur créé avec succès',
            'data' => $user->load('quartierRelation')
        ], 201);
    }

    // Mettre à jour un utilisateur
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'Utilisateur non trouvé'], 404);

        $validated = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,'.$id,
            'password' => 'sometimes|string|min:6',
            'role' => 'sometimes|string|in:citoyen,responsable,brigade',
            'telephone' => 'nullable|string|max:20',
            'quartier' => 'nullable|string|max:255',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        // Créer ou récupérer le quartier si modifié
        if (!empty($validated['quartier'])) {
            Quartier::firstOrCreate(['nom' => $validated['quartier']]);
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Utilisateur mis à jour',
            'data' => $user->load('quartierRelation')
        ], 200);
    }
}
