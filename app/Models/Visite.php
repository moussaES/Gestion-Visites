<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Visite extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'user_id',
        'date_arrivee',
        'date_sortie',
        'motif',
        'personne_rencontree',
        'statut'
    ];

    protected $casts = [
        'date_arrivee' => 'datetime',
        'date_sortie' => 'datetime',
    ];

    const STATUT_EN_COURS = 'EN_COURS';
    const STATUT_TERMINEE = 'TERMINEE';
    

    /**
     * Relation: Une visite appartient à un client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Relation: Une visite est enregistrée par un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor pour obtenir la durée de la visite
     */
    public function getDureeAttribute()
    {
        if ($this->date_sortie) {
            return $this->date_arrivee->diffForHumans($this->date_sortie, true);
        }
        return $this->date_arrivee->diffForHumans(null, true);
    }

    /**
     * Scope pour les visites en cours
     */
    public function scopeEnCours($query)
    {
        return $query->where('statut', self::STATUT_EN_COURS);
    }

    /**
     * Scope pour les visites terminées
     */
    public function scopeTerminees($query)
    {
        return $query->where('statut', self::STATUT_TERMINEE);
    }

    /**
     * Scope pour les visites d'aujourd'hui
     */
    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date_arrivee', Carbon::today());
    }

    /**
     * Scope pour les visites de cette semaine
     */
    public function scopeCetteSemaine($query)
    {
        return $query->whereBetween('date_arrivee', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ]);
    }
}