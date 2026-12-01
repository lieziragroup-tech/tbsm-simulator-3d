<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HazardRule extends Model
{
    protected $fillable = ['source_elec_type', 'target_elec_type', 'severity', 'effect_anim', 'warning_message'];
}
