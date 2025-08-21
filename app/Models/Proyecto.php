<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'semillero_id',
        'fase_actual_id',
        'fecha_inicio',
        'fecha_fin', // Asegurar que coincida con la migración
        'activo'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
    ];

    public function semillero()
    {
        return $this->belongsTo(Semillero::class);
    }

    public function faseActual()
    {
        return $this->belongsTo(FaseProyecto::class, 'fase_actual_id');
    }

    public function fases()
    {
        return $this->hasMany(FaseProyecto::class);
    }

    public function integrantes()
    {
        return $this->hasMany(IntegranteHistorial::class);
    }
}
