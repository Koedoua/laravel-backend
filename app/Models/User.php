<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Foundation\Auth\User as Authenticatable;
    use Illuminate\Notifications\Notifiable;
    use Laravel\Sanctum\HasApiTokens;

    class User extends Authenticatable
    {
        use HasApiTokens, HasFactory, Notifiable;

        protected $fillable = [
            'nom',
            'prenom',
            'email',
            'password',
            'telephone',
            'role',
            'quartier', // string conservé
        ];

        protected $hidden = [
            'password',
            'remember_token'
        ];

        // Relation One-to-One : l’utilisateur a un quartier texte,
        // on peut retrouver l’objet Quartier correspondant
        public function quartierRelation()
        {
            // Correction : Utiliser 'quartier' (la colonne string dans User) pour matcher 'nom' dans Quartier
            return $this->hasOne(Quartier::class, 'nom', 'quartier');
        }

        public function signalements()
        {
            return $this->hasMany(Signalement::class, 'utilisateur_id');
        }

        // 1. Relation pour les interventions initiées par la Brigade (brigade_id)
        public function interventionsBrigade()
        {
            return $this->hasMany(Intervention::class, 'brigade_id');
        }

        // 2. NOUVELLE RELATION : Interventions où cet utilisateur est le Responsable (responsable_id)
        public function interventionsResponsable()
        {
            return $this->hasMany(Intervention::class, 'responsable_id');
        }
    }