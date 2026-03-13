<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DemandeStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'demande_status_histories';

    protected $fillable = [
        'demande_id',
        'status',
        'comment',
        'changed_by_user_id',
    ];

    public function demande()
    {
        return $this->belongsTo(Demande::class, 'demande_id');
    }
}
