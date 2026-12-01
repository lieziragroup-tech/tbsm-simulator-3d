<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ScenarioWire extends Model
{
    protected $fillable = ['scenario_id', 'wire_role', 'from_terminal_key', 'to_terminal_key', 'wire_color_hex'];
    public function scenario() { return $this->belongsTo(Scenario::class); }
}
