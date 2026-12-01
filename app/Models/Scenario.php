<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Scenario extends Model
{
    protected $fillable = ['code', 'subsystem_id', 'created_by', 'mode', 'difficulty', 'title', 'symptom_text', 'hint_text', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function subsystem() { return $this->belongsTo(Subsystem::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function wires() { return $this->hasMany(ScenarioWire::class); }
    public function attempts() { return $this->hasMany(Attempt::class); }
}
