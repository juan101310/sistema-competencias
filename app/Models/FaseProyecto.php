<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaseProyecto extends Model
{
    use HasFactory;

    protected $table = 'fases_proyecto';

    protected $fillable = [
        'proyecto_id',
        'tipo_fase',
        'fecha_inicio',
        'fecha_fin',
        'observaciones',
        'completada'
    ];

    // Agregar un accessor para obtener el nombre de la fase
    public function getNombreAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->tipo_fase));
    }

    // Agregar un accessor para calcular el porcentaje
    public function getPorcentajeCompletadoAttribute()
    {
        if ($this->completada) {
            return 100;
        }
        
        $porcentajes = [
            'propuesta' => 15,
            'analisis' => 30,
            'diseno' => 45,
            'desarrollo' => 65,
            'prueba' => 85,
            'implantacion' => 95
        ];
        
        return $porcentajes[$this->tipo_fase] ?? 0;
    }

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'completada' => 'boolean',
    ];

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }

    public function proyectosConEstaFaseActual()
    {
        return $this->hasMany(Proyecto::class, 'fase_actual_id');
    }
}
