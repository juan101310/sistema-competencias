<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IntegranteHistorial extends Model
{
    use HasFactory;

    protected $table = 'integrantes_historial';

    protected $fillable = [
        'user_id',
        'semillero_id',
        'proyecto_id',
        'fecha_ingreso',
        'fecha_salida',
        'activo',
        'observaciones'
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_salida' => 'date',
        'activo' => 'boolean',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function semillero()
    {
        return $this->belongsTo(Semillero::class);
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }
}
