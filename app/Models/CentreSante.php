<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentreSante extends Model
{
    use HasFactory;

    protected $table = 'centre_santes';

    protected $fillable = [
        'nom',
        'type',
        'code_agrement',
        'directeur',
        'region',
        'departement',
        'ville',
        'commune',
        'quartier',
        'email',
        'telephone',
        'status',
        'user_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ==================== Relationships ====================

    /**
     * Relation avec l'utilisateur responsable
     */
    public function responsable()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ==================== Scopes ====================

    /**
     * Scope pour les centres actifs
     */
    public function scopeActif($query)
    {
        return $query->where('status', 'actif');
    }

    /**
     * Scope pour les centres inactifs
     */
    public function scopeInactif($query)
    {
        return $query->where('status', 'inactif');
    }

    /**
     * Scope pour filtrer par région
     */
    public function scopeParRegion($query, $region)
    {
        return $query->where('region', $region);
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeParType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour filtrer par ville
     */
    public function scopeParVille($query, $ville)
    {
        return $query->where('ville', $ville);
    }

    /**
     * Scope pour rechercher par nom
     */
    public function scopeRecherche($query, $terme)
    {
        return $query->where('nom', 'like', "%{$terme}%")
                     ->orWhere('code_agrement', 'like', "%{$terme}%")
                     ->orWhere('directeur', 'like', "%{$terme}%");
    }

    // ==================== Accessors & Mutators ====================

    /**
     * Obtenir le nom du centre avec son type
     */
    public function getNomCompletAttribute()
    {
        return "{$this->nom} ({$this->type})";
    }

    /**
     * Obtenir le statut lisible
     */
    public function getStatutLisibleAttribute()
    {
        return [
            'actif' => 'Actif',
            'inactif' => 'Inactif',
        ][$this->status] ?? $this->status;
    }

    /**
     * Obtenir le type lisible
     */
    public function getTypeLisibleAttribute()
    {
        return [
            'hopital_general' => 'Hôpital Général',
            'clinique' => 'Clinique Privée',
            'cms' => 'CMS',
            'maternite' => 'Maternité',
        ][$this->type] ?? $this->type;
    }
}
