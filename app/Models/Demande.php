<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;

    // Constantes de statut
    public const STATUS_EN_ATTENTE = 'en_attente';
    public const STATUS_EN_COURS = 'en_cours';
    public const STATUS_PIECES_MANQUANTES = 'pieces_manquantes';
    public const STATUS_VALIDEE = 'validee';
    public const STATUS_REJETEE = 'rejetee';
    public const STATUS_DISPONIBLE = 'disponible';

    // Constantes de type
    public const TYPE_ACTE = 'acte_naissance';
    // alias maintained for compatibility with older code and documentation
    public const TYPE_ACTE_NAISSANCE = self::TYPE_ACTE;
    public const TYPE_DUPLICATA = 'duplicata';

    protected $fillable = [
        'user_id',
        'type',
        'status',
        'details',
        'documents',
        'centre_id',
        'acte_id',
        'reference',
        'tracking_number',
        'payload',
        'required_documents',
        'uploaded_documents_path',
        'extra_documents_path',
        'missing_documents',
        'rejection_reason',
        'validated_at',
        'available_at',
    ];

    protected $casts = [
        'documents' => 'array',
        'details' => 'array',
        'payload' => 'array',
        'required_documents' => 'array',
        'missing_documents' => 'array',
        'uploaded_documents_path' => 'array',
        'extra_documents_path' => 'array',
        'validated_at' => 'datetime',
        'available_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function centre()
    {
        return $this->belongsTo(Centre::class);
    }

    public function acte()
    {
        return $this->belongsTo(Acte::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(DemandeStatusHistory::class);
    }

    /**
     * Scope: Filter demandes owned by user_id
     */
    public function scopeOwnedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Check if the demande can be downloaded as PDF
     */
    public function isDownloadable()
    {
        return in_array($this->status, [
            self::STATUS_VALIDEE,
            self::STATUS_DISPONIBLE,
        ], true);
    }

    /**
     * Check if documents can be added to this demande
     */
    public function canAddDocuments()
    {
        return in_array($this->status, [
            self::STATUS_EN_ATTENTE,
            self::STATUS_PIECES_MANQUANTES,
        ], true);
    }

    /**
     * Get human-readable status label
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            self::STATUS_EN_ATTENTE => 'En attente',
            self::STATUS_EN_COURS => 'En cours',
            self::STATUS_PIECES_MANQUANTES => 'Pièces manquantes',
            self::STATUS_VALIDEE => 'Validée',
            self::STATUS_REJETEE => 'Rejetée',
            self::STATUS_DISPONIBLE => 'Disponible',
            default => ucfirst($this->status),
        };
    }

    public static function generateReference()
    {
        return 'DEM-' . strtoupper(uniqid());
    }

    /**
     * Generate a unique tracking number
     */
    public static function generateTrackingNumber()
    {
        return 'TRK-' . strtoupper(uniqid());
    }
}
