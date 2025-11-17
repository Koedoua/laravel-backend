<?php

namespace App\Http\Controllers;

use App\Models\Signalement;
use App\Models\Quartier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SignalementController extends Controller
{
    // Lister tous les signalements
    public function index()
    {
        // On renvoie aussi la relation utilisateur pour l'affichage côté frontend
        $signalements = Signalement::with('utilisateur')->get();

        // Ajouter l'URL complète de la photo
        $signalements->map(function ($s) {
            $s->photo_url = $s->photo ? Storage::url($s->photo) : null;
            return $s;
        });

        return response()->json([
            'success' => true,
            'data' => $signalements
        ], 200);
    }

    // Détails d’un signalement
    public function show($id)
    {
        $signalement = Signalement::with('utilisateur')->find($id);
        if (!$signalement) {
            return response()->json(['success' => false, 'message' => 'Signalement non trouvé'], 404);
        }

        // Ajouter l'URL complète de la photo
        $signalement->photo_url = $signalement->photo ? Storage::url($signalement->photo) : null;

        return response()->json(['success' => true, 'data' => $signalement], 200);
    }

    // Créer un signalement
    public function store(Request $request)
{
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'required|string|max:1000',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'localisation' => 'nullable|string|max:255',
        'quartier' => 'nullable|string',
        'is_anonyme' => 'boolean',
    ]);

    if ($request->hasFile('photo')) {
        $validated['photo'] = $request->file('photo')->store('signalements', 'public');
    }

    $validated['utilisateur_id'] = $request->user()->id;
    $validated['statut'] = 'en_attente';
    $validated['date_signalement'] = now();

    if (!empty($validated['quartier'])) {
        Quartier::firstOrCreate(['nom' => $validated['quartier']]);
    }

    $signalement = Signalement::create($validated);
    $signalement->photo_url = $signalement->photo ? Storage::url($signalement->photo) : null;

    return response()->json([
        'success' => true,
        'message' => 'Signalement créé avec succès',
        'data' => $signalement->load('utilisateur'),
    ], 201);
}

}
