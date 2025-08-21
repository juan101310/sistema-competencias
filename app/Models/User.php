<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'cedula',
        'email',
        'password',
        'role_id',
        'semillero_id',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Relaciones
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function semillero()
    {
        return $this->belongsTo(Semillero::class);
    }

    public function semillerosComoDirector()
    {
        return $this->hasMany(Semillero::class, 'director_id');
    }

    public function historialIntegrante()
    {
        return $this->hasMany(IntegranteHistorial::class);
    }

    public function proyectos()
    {
        return $this->belongsToMany(Proyecto::class, 'integrantes_historial', 'user_id', 'proyecto_id')
                    ->withPivot('fecha_ingreso', 'fecha_salida', 'activo', 'observaciones')
                    ->withTimestamps();
    }

    public function proyectosActivos()
    {
        return $this->proyectos()->wherePivot('activo', true);
    }
}
