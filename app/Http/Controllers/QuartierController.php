<?php

namespace App\Http\Controllers;

use App\Models\Quartier;
use Illuminate\Http\Request;

class QuartierController extends Controller
{
    // Lister tous les quartiers avec responsable
    public function index()
    {
        $quartiers = Quartier::with('responsable')->get();

        return response()->json([
            'success' => true,
            'data' => $quartiers
        ], 200);
    }

    // Détails d’un quartier
    public function show($id)
    {
        $quartier = Quartier::with('responsable')->find($id);
        if (!$quartier) {
            return response()->json(['success' => false, 'message' => 'Quartier non trouvé'], 404);
        }
        return response()->json(['success' => true, 'data' => $quartier], 200);
    }

    // Créer un quartier
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'responsable_id' => 'nullable|exists:users,id'
        ]);

        $quartier = Quartier::create($validated);
        return response()->json([
            'success' => true,
            'message' => 'Quartier créé avec succès',
            'data' => $quartier->load('responsable')
        ], 201);
    }

    // Mettre à jour un quartier
    public function update(Request $request, $id)
    {
        $quartier = Quartier::find($id);
        if (!$quartier) {
            return response()->json(['success' => false, 'message' => 'Quartier non trouvé'], 404);
        }

        $validated = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'responsable_id' => 'nullable|exists:users,id'
        ]);

        $quartier->update($validated);
        return response()->json([
            'success' => true,
            'message' => 'Quartier mis à jour',
            'data' => $quartier->load('responsable')
        ], 200);
    }

    // Supprimer un quartier
    public function destroy($id)
    {
        $quartier = Quartier::find($id);
        if (!$quartier) {
            return response()->json(['success' => false, 'message' => 'Quartier non trouvé'], 404);
        }

        $quartier->delete();
        return response()->json(['success' => true, 'message' => 'Quartier supprimé'], 200);
    }
}
