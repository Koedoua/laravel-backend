<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Quartier extends Model
    {
        use HasFactory;

        protected $fillable = [
            'nom',
            'responsable_id',
        ];

        // Relation avec le responsable du quartier (User)
        public function responsable()
        {
            return $this->belongsTo(User::class, 'responsable_id');
        }

        // CORRECTION 1 : Tous les utilisateurs du quartier
        // Nous utilisons 'nom' de cette table pour matcher la colonne 'quartier' (string) de la table Users.
        public function utilisateurs()
        {
            return $this->hasMany(User::class, 'quartier', 'nom');
        }

        // CORRECTION 2 : Tous les signalements du quartier
        // Nous utilisons 'nom' de cette table pour matcher la colonne 'quartier' (string) de la table Signalements.
        public function signalements()
        {
            return $this->hasMany(Signalement::class, 'quartier', 'nom');
        }
    }