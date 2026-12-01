<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    protected $fillable = ['nis_nip', 'name', 'password', 'role', 'class_name'];
    protected $hidden = ['password', 'remember_token'];

    public function attempts() { return $this->hasMany(Attempt::class); }
    public function createdScenarios() { return $this->hasMany(Scenario::class, 'created_by'); }
}
