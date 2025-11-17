<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signalement extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'photo',
        'localisation',
        'statut',
        'date_signalement',
        'utilisateur_id',
        'quartier', 
        'is_anonyme'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class, 'signalement_id');
    }
}
