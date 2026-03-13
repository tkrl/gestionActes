<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acte extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_acte',
        'type_acte',
        'date_naissance',
        'lieu_naissance',
        'nom_enfant',
        'prenom_enfant',
        'sexe',
        'nom_pere',
        'prenom_pere',
        'nom_mere',
        'prenom_mere',
        'date_declaration',
        'centre_id',
        'status',
        'fichier_num',
        'pdf_1',
        'pdf_2',
        'pdf_3',
        'pdf_4',
        'pdf_5',
        'pdf_6',
        'pdf_7',
        'pdf_8',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_declaration' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec le centre d'état civil
     */
    public function centre()
    {
        return $this->belongsTo(Centre::class);
    }

    /**
     * Relation avec les demandes
     */
    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    /**
     * Scope: Actes numérisés (avec fichier)
     */
    public function scopeScanned($query)
    {
        return $query->whereNotNull('fichier_num');
    }

    /**
     * Scope: Actes validés
     */
    public function scopeValidated($query)
    {
        return $query->where('status', 'valide');
    }

    /**
     * Scope: Actes en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'en_attente');
    }

    /**
     * Scope: Actes rejetés
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejete');
    }
}
