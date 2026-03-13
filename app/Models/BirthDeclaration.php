<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class BirthDeclaration extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_AWAITING_SIGNATURE = 'awaiting_signature';
    public const STATUS_SENDING = 'sending';
    public const STATUS_VALIDATED = 'validated';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'dossier_number',
        'mother_full_name',
        'mother_cni_number',
        'child_sex',
        'child_weight_kg',
        'delivery_type',
        'birth_date',
        'birth_time',
        'doctor_name',
        'department',
        'commune',
        'civil_registry_id',
        'certificate_path',
        'status',
        'rejection_reason',
        'transmitted_at',
        'validated_at',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'transmitted_at' => 'datetime',
        'validated_at' => 'datetime',
    ];

    protected $appends = [
        'child_sex_label',
        'birth_datetime_human',
        'status_label',
        'status_badge_class',
    ];

    /* =========================
       Relations
       ========================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function civilRegistry()
    {
        return $this->belongsTo(Centre::class, 'civil_registry_id');
    }

    /* =========================
       Accessors
       ========================= */

    public function getChildSexLabelAttribute(): string
    {
        return $this->child_sex === 'F' ? 'Féminin' : 'Masculin';
    }

    public function getBirthDateTimeAttribute(): Carbon
    {
        // birth_time stocké "HH:MM"
        $date = $this->birth_date?->format('Y-m-d') ?? now()->format('Y-m-d');
        $time = $this->birth_time ?: '00:00';

        return Carbon::parse("$date $time");
    }

    public function getBirthDatetimeHumanAttribute(): string
    {
        // Accès direct aux propriétés pour éviter boucle infinie sur l'accesseur
        $date = $this->birth_date?->format('Y-m-d') ?? now()->format('Y-m-d');
        $time = $this->birth_time ?: '00:00';
        $dt = Carbon::parse("$date $time");

        if (!$dt) {
            return '';
        }

        $dt = $dt->locale('fr');

        if ($dt->isToday()) {
            return "Aujourd'hui, " . $dt->format('H:i');
        }
        if ($dt->isYesterday()) {
            return "Hier, " . $dt->format('H:i');
        }

        return $dt->translatedFormat('d/m/Y H:i');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_VALIDATED => 'Validé par BUNEC',
            self::STATUS_SENDING => "En cours d'envoi",
            self::STATUS_AWAITING_SIGNATURE => 'Attente Signature',
            self::STATUS_REJECTED => 'Rejeté',
            self::STATUS_DRAFT => 'Brouillon',
            default => ucfirst((string) $this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        // Classes Bootstrap (utilisées dans la vue)
        return match ($this->status) {
            self::STATUS_VALIDATED => 'bg-success-subtle',
            self::STATUS_SENDING => 'bg-primary-subtle',
            self::STATUS_AWAITING_SIGNATURE => 'bg-warning-subtle',
            self::STATUS_REJECTED => 'bg-danger-subtle',
            self::STATUS_DRAFT => 'bg-secondary-subtle text-secondary',
            default => 'bg-secondary-subtle text-secondary',
        };
    }

    /* =========================
       Scopes
       ========================= */

    public function scopeForCurrentUser(Builder $query): Builder
    {
        return $query->where('user_id', auth()->id());
    }

    public function scopeSearch(Builder $query, ?string $q): Builder
    {
        if (!$q) return $query;

        $q = trim($q);

        return $query->where(function (Builder $sub) use ($q) {
            $sub->where('dossier_number', 'like', "%{$q}%")
                ->orWhere('mother_full_name', 'like', "%{$q}%")
                ->orWhere('mother_cni_number', 'like', "%{$q}%");
        });
    }

    /* =========================
       Helpers
       ========================= */

    public static function generateDossierNumber(int $id): string
    {
        return 'H-' . now()->format('Y') . '-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
    }
}
