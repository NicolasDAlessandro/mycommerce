<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'config',
        'plan',
        'activo',
        'ultima_conexion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'config' => 'array',
        'ultima_conexion' => 'datetime',
    ];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
    
    public function settings()
    {
        return $this->hasOne(UserSetting::class);
    }

}
