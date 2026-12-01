<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    protected $fillable = ['subsystem_id', 'code', 'name', 'sprite_path', 'glb_model_path', 'pos_x', 'pos_y', 'is_busbar'];
    protected $casts = ['is_busbar' => 'boolean'];
    public function subsystem() { return $this->belongsTo(Subsystem::class); }
    public function terminals() { return $this->hasMany(Terminal::class); }
}
