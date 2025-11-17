<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Signalement;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    // Liste toutes les interventions avec pagination
    public function index()
    {
        return response()->json(
            Intervention::with(['signalement', 'brigade', 'responsable'])->paginate(10),
            200
        );
    }

    // Détails d'une intervention
    public function show($id)
    {
        $intervention = Intervention::with(['signalement', 'brigade', 'responsable'])->find($id);
        if (!$intervention) {
            return response()->json(['message' => 'Intervention non trouvée'], 404);
        }
        return response()->json($intervention, 200);
    }

    // Brigade crée une intervention
    public function store(Request $request)
    {
        $validated = $request->validate([
            'signalement_id' => 'required|exists:signalements,id',
        ]);

        $intervention = Intervention::create([
            'signalement_id'    => $validated['signalement_id'],
            'brigade_id'        => $request->user()->id,
            'date_intervention' => now(),
            'statut'            => Intervention::STATUT_EN_COURS,
        ]);

        // Mettre à jour le signalement lié
        $signalement = $intervention->signalement;
        if ($signalement) {
            $signalement->update(['statut' => Intervention::STATUT_EN_COURS]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Intervention créée par la brigade',
            'data'    => $intervention->load(['signalement','brigade'])
        ], 201);
    }

    // Responsable ajoute photo preuve + commentaire
    public function addPreuve(Request $request, $id)
    {
        $intervention = Intervention::find($id);
        if (!$intervention) {
            return response()->json(['message' => 'Intervention non trouvée'], 404);
        }

        $validated = $request->validate([
            'responsable_id' => 'required|exists:users,id',
            'photo_preuve'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'commentaire'    => 'nullable|string|max:1000',
        ]);

        // Sauvegarde de la photo si envoyée
        if ($request->hasFile('photo_preuve')) {
            $path = $request->file('photo_preuve')->store('interventions', 'public');
            $intervention->photo_preuve = $path;
        }

        // Mise à jour des champs
        $intervention->responsable_id    = $validated['responsable_id'];
        $intervention->commentaire       = $validated['commentaire'];
        $intervention->date_intervention = now();
        $intervention->statut            = Intervention::STATUT_PREUVE_FOURNIE;

        $intervention->save();

        return response()->json([
            'success' => true,
            'message' => 'Preuve ajoutée par le responsable',
            'data'    => $intervention->load(['signalement','brigade','responsable'])
        ], 200);
    }

    // Brigade valide ou rejette l’intervention
    public function updateValidation(Request $request, $id)
    {
        $intervention = Intervention::find($id);
        if (!$intervention) {
            return response()->json(['message' => 'Intervention non trouvée'], 404);
        }

        $validated = $request->validate([
            'validation' => 'required|string|in:' . Intervention::VALIDATION_VALIDE . ',' . Intervention::VALIDATION_REJETE,
        ]);

        $intervention->validation = $validated['validation'];

        // Mettre à jour le signalement lié
        $signalement = $intervention->signalement;
        if ($signalement) {
            if ($validated['validation'] === Intervention::VALIDATION_VALIDE) {
                $signalement->update(['statut' => Intervention::STATUT_TERMINE]);
                $intervention->statut = Intervention::STATUT_TERMINE;
            } else {
                $signalement->update(['statut' => Intervention::STATUT_EN_ATTENTE]);
                $intervention->statut = Intervention::STATUT_EN_ATTENTE;
            }
        }

        $intervention->save();

        return response()->json([
            'success' => true,
            'message' => 'Validation mise à jour par la brigade',
            'data'    => $intervention->load(['signalement','brigade','responsable'])
        ], 200);
    }
}
