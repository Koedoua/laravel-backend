<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    use HasFactory;

    protected $fillable = [
        'signalement_id',
        'brigade_id',
        'responsable_id',
        'date_intervention',
        'photo_preuve',
        'commentaire',
        'validation',
        'statut',
    ];

    //  Définition des statuts possibles
    public const STATUT_EN_ATTENTE     = 'en_attente';
    public const STATUT_EN_COURS       = 'en_cours';
    public const STATUT_PREUVE_FOURNIE = 'preuve_fournie';
    public const STATUT_TERMINE        = 'termine';

    // Définition des validations possibles
    public const VALIDATION_VALIDE = 'valide';
    public const VALIDATION_REJETE = 'rejete';

    // Relation vers le signalement
    public function signalement()
    {
        return $this->belongsTo(Signalement::class, 'signalement_id');
    }

    // Relation vers l'utilisateur brigade
    public function brigade()
    {
        return $this->belongsTo(User::class, 'brigade_id');
    }

    // Relation vers l'utilisateur responsable
    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }
}
