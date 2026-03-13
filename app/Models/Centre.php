<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Centre extends Model
{
    use HasFactory;
    protected $table = 'centres';
    protected $fillable = ['center_code','center_name','center_type','username','password','agent_role','townhall_name','nom','municipality','commune','approval_number','region','department','city','type','office_name','primary_center_id','neighborhood','user_id','status'];
    protected $hidden = ['password'];
    public function user() { return $this->belongsTo(User::class); }
    public function primaryCenter() { return $this->belongsTo(Centre::class, 'primary_center_id'); }
    public function secondaryCenters() { return $this->hasMany(Centre::class, 'primary_center_id'); }
    public function actes() { return $this->hasMany(Acte::class, 'center_id'); }
    public function demandes() { return $this->hasMany(Demande::class, 'center_id'); }
}