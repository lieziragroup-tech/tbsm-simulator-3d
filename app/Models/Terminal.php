<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Terminal extends Model
{
    protected $fillable = ['component_id', 'terminal_key', 'pin_label', 'wire_color_code', 'wire_color_hex', 'electrical_type', 'rel_x', 'rel_y'];
    public function component() { return $this->belongsTo(Component::class); }
}
