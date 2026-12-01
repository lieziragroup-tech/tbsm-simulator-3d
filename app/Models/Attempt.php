<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    protected $fillable = ['user_id', 'scenario_id', 'submitted_wires_json', 'hazard_log_json', 'score', 'duration_sec', 'hint_used'];
    protected $casts = [
        'submitted_wires_json' => 'array',
        'hazard_log_json' => 'array',
        'hint_used' => 'boolean',
    ];
    public function user() { return $this->belongsTo(User::class); }
    public function scenario() { return $this->belongsTo(Scenario::class); }
}
