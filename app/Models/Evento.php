<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',        // Cambiar 'titulo' por 'nombre'
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'ubicacion',
        'creado_por',    // Cambiar 'creador_id' por 'creado_por'
        'publico',       // Cambiar 'visible_para_todos' por 'publico'
        'semillero_id',
        'tipo'           // Agregar campo tipo
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'publico' => 'boolean',
    ];

    public function creador()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function semillero()
    {
        return $this->belongsTo(Semillero::class);
    }
}
