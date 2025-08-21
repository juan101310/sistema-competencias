<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Semillero;
use App\Models\FaseProyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        return view('admin.reportes.index');
    }

    public function proyectosPorFase()
    {
        $reporteData = Proyecto::select(
                'proyectos.id',
                'proyectos.titulo',
                'proyectos.fecha_inicio',
                'proyectos.fecha_fin',
                'semilleros.nombre as semillero_nombre',
                'fase_actual.tipo_fase as fase_actual',
                DB::raw('CASE 
                    WHEN fase_actual.completada = 1 THEN 100
                    WHEN fase_actual.completada = 0 THEN 
                        CASE fase_actual.tipo_fase
                            WHEN "propuesta" THEN 15
                            WHEN "analisis" THEN 30
                            WHEN "diseno" THEN 45
                            WHEN "desarrollo" THEN 65
                            WHEN "prueba" THEN 85
                            WHEN "implantacion" THEN 95
                            ELSE 0
                        END
                    ELSE 0
                END as porcentaje_completado'),
                DB::raw('CASE 
                    WHEN proyectos.fecha_fin < CURDATE() AND fase_actual.completada = 0 THEN "Retrasado"
                    WHEN fase_actual.completada = 1 THEN "Completado"
                    WHEN fase_actual.tipo_fase = "implantacion" THEN "En progreso avanzado"
                    WHEN fase_actual.tipo_fase IN ("desarrollo", "prueba") THEN "En progreso medio"
                    WHEN fase_actual.tipo_fase IN ("propuesta", "analisis", "diseno") THEN "En progreso inicial"
                    ELSE "Iniciando"
                END as estado_proyecto')
            )
            ->join('semilleros', 'proyectos.semillero_id', '=', 'semilleros.id')
            ->leftJoin('fases_proyecto as fase_actual', 'proyectos.fase_actual_id', '=', 'fase_actual.id')
            ->orderBy('semilleros.nombre')
            ->orderBy('proyectos.titulo')
            ->get();
    
        // Estadísticas generales corregidas
        $estadisticas = [
            'total_proyectos' => Proyecto::count(),
            'proyectos_completados' => Proyecto::whereHas('faseActual', function($query) {
                $query->where('completada', true);
            })->count(),
            'proyectos_retrasados' => Proyecto::where('fecha_fin', '<', now())
                ->whereHas('faseActual', function($query) {
                    $query->where('completada', false);
                })->count(),
            'semilleros_activos' => Semillero::where('activo', true)->count() // Corregido: era 'estado' = 'Activo'
        ];
    
        return view('admin.reportes.proyectos-por-fase', compact('reporteData', 'estadisticas'));
    }

    public function semilleroEstadisticas()
    {
        $semilleros = Semillero::withCount([
            'proyectos',
            'proyectos as proyectos_completados' => function($query) {
                $query->whereHas('faseActual', function($q) {
                    $q->where('porcentaje_completado', 100);
                });
            },
            'proyectos as proyectos_activos' => function($query) {
                $query->whereHas('faseActual', function($q) {
                    $q->where('porcentaje_completado', '<', 100);
                });
            }
        ])->with(['director'])->get();

        return view('admin.reportes.semilleros-estadisticas', compact('semilleros'));
    }

    public function exportarReporte(Request $request)
    {
        $tipo = $request->get('tipo', 'proyectos-fase');
        
        // Aquí se puede implementar la exportación a PDF o Excel
        // Por ahora retornamos la vista para imprimir
        
        if ($tipo === 'proyectos-fase') {
            return $this->proyectosPorFase();
        } elseif ($tipo === 'semilleros') {
            return $this->semilleroEstadisticas();
        }
        
        return redirect()->route('admin.reportes.index');
    }
}