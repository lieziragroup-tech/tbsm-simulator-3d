<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Subsystem extends Model
{
    protected $fillable = ['code', 'name', 'description', 'sort_order'];
    public function components() { return $this->hasMany(Component::class); }
    public function scenarios() { return $this->hasMany(Scenario::class); }
}
