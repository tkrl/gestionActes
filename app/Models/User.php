<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'prenom',
        'nom',
        'email',
        'phone',
        'password',
        'role',
        'is_blocked'
    ];

    protected $casts = [
        'password_needs_reset' => 'boolean',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isCitoyen()
    {
        return $this->role === 'citoyen';
    }

    public function isOfficier()
    {
        return $this->role === 'officier';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function birthDeclarations()
    {
        return $this->hasMany(\App\Models\BirthDeclaration::class);
    }

    public function getFullNameAttribute()
    {
        return ($this->prenom ? $this->prenom . ' ' : '') . $this->nom;
    }

    protected static function booted()
    {
        // Prevent creating a second admin
        static::creating(function ($user) {
            if (isset($user->role) && $user->role === 'admin') {
                if (self::where('role', 'admin')->exists()) {
                    throw new \Exception('Un seul administrateur est autorisé.');
                }
            }
        });

        // Prevent updating another user to admin if one already exists
        static::updating(function ($user) {
            if ($user->isDirty('role') && $user->role === 'admin') {
                $existing = self::where('role', 'admin')->first();
                if ($existing && $existing->id !== $user->id) {
                    throw new \Exception('Un seul administrateur est autorisé.');
                }
            }
        });
    }

}
