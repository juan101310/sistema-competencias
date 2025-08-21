<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\FaseProyecto;
use App\Models\Semillero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProyectoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role->nombre === 'Administrador') {
            $proyectos = Proyecto::with(['semillero', 'faseActual'])->get();
        } elseif ($user->role->nombre === 'Director') {
            $semillero = Semillero::where('director_id', $user->id)->first();
            if ($semillero) {
                $proyectos = Proyecto::where('semillero_id', $semillero->id)
                    ->with(['semillero', 'faseActual'])
                    ->get();
            } else {
                $proyectos = collect();
            }
        } else {
            // Estudiante - obtener proyectos en los que participa
            $proyectos = $user->proyectos()->with(['semillero', 'faseActual'])->get();
        }
        
        return view('proyectos.index', compact('proyectos'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if ($user->role->nombre === 'Administrador') {
            $semilleros = Semillero::all();
        } elseif ($user->role->nombre === 'Director') {
            $semilleros = Semillero::where('director_id', $user->id)->get();
        } else {
            return redirect()->route('proyectos.index')
                ->with('error', 'No tienes permisos para crear proyectos.');
        }
        
        return view('proyectos.create', compact('semilleros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'semillero_id' => 'required|exists:semilleros,id',
        ]);
        
        $proyecto = Proyecto::create($request->all());
        
        // Crear fases iniciales del proyecto
        $fases = [
            ['nombre' => 'Planificación', 'descripcion' => 'Fase inicial de planificación del proyecto', 'orden' => 1],
            ['nombre' => 'Desarrollo', 'descripcion' => 'Fase de desarrollo e implementación', 'orden' => 2],
            ['nombre' => 'Evaluación', 'descripcion' => 'Fase de evaluación y pruebas', 'orden' => 3],
            ['nombre' => 'Cierre', 'descripcion' => 'Fase de cierre y documentación final', 'orden' => 4],
        ];
        
        foreach ($fases as $fase) {
            $fase['proyecto_id'] = $proyecto->id;
            FaseProyecto::create($fase);
        }
        
        // Establecer la primera fase como fase actual
        $primeraFase = FaseProyecto::where('proyecto_id', $proyecto->id)
            ->orderBy('orden', 'asc')
            ->first();
            
        $proyecto->fase_actual_id = $primeraFase->id;
        $proyecto->save();
        
        return redirect()->route('proyectos.show', $proyecto)
            ->with('success', 'Proyecto creado exitosamente.');
    }

    public function show(Proyecto $proyecto)
    {
        $proyecto->load(['semillero', 'faseActual', 'fases' => function($query) {
            $query->orderBy('orden', 'asc');
        }]);
        
        return view('proyectos.show', compact('proyecto'));
    }

    public function edit(Proyecto $proyecto)
    {
        $user = Auth::user();
        
        // Verificar permisos
        if ($user->role->nombre === 'Estudiante') {
            return redirect()->route('proyectos.index')
                ->with('error', 'No tienes permisos para editar proyectos.');
        }
        
        if ($user->role->nombre === 'Director') {
            $semillero = Semillero::where('director_id', $user->id)->first();
            if (!$semillero || $proyecto->semillero_id !== $semillero->id) {
                return redirect()->route('proyectos.index')
                    ->with('error', 'No tienes permisos para editar este proyecto.');
            }
        }
        
        if ($user->role->nombre === 'Administrador') {
            $semilleros = Semillero::all();
        } else {
            $semilleros = Semillero::where('director_id', $user->id)->get();
        }
        
        return view('proyectos.edit', compact('proyecto', 'semilleros'));
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'semillero_id' => 'required|exists:semilleros,id',
        ]);
        
        $proyecto->update($request->all());
        
        return redirect()->route('proyectos.show', $proyecto)
            ->with('success', 'Proyecto actualizado exitosamente.');
    }

    public function destroy(Proyecto $proyecto)
    {
        $user = Auth::user();
        
        // Verificar permisos
        if ($user->role->nombre === 'Estudiante') {
            return redirect()->route('proyectos.index')
                ->with('error', 'No tienes permisos para eliminar proyectos.');
        }
        
        if ($user->role->nombre === 'Director') {
            $semillero = Semillero::where('director_id', $user->id)->first();
            if (!$semillero || $proyecto->semillero_id !== $semillero->id) {
                return redirect()->route('proyectos.index')
                    ->with('error', 'No tienes permisos para eliminar este proyecto.');
            }
        }
        
        $proyecto->delete();
        
        return redirect()->route('proyectos.index')
            ->with('success', 'Proyecto eliminado exitosamente.');
    }

    public function avanzarFase(Proyecto $proyecto)
    {
        $user = Auth::user();
        
        // Verificar permisos
        if ($user->role->nombre === 'Estudiante') {
            return redirect()->route('proyectos.show', $proyecto)
                ->with('error', 'No tienes permisos para avanzar la fase del proyecto.');
        }
        
        if ($user->role->nombre === 'Director') {
            $semillero = Semillero::where('director_id', $user->id)->first();
            if (!$semillero || $proyecto->semillero_id !== $semillero->id) {
                return redirect()->route('proyectos.show', $proyecto)
                    ->with('error', 'No tienes permisos para avanzar la fase de este proyecto.');
            }
        }
        
        // Obtener la fase actual y la siguiente
        $faseActual = $proyecto->faseActual;
        $siguienteFase = FaseProyecto::where('proyecto_id', $proyecto->id)
            ->where('orden', '>', $faseActual->orden)
            ->orderBy('orden', 'asc')
            ->first();
            
        if ($siguienteFase) {
            $proyecto->fase_actual_id = $siguienteFase->id;
            $proyecto->save();
            
            return redirect()->route('proyectos.show', $proyecto)
                ->with('success', 'Fase del proyecto avanzada exitosamente.');
        } else {
            return redirect()->route('proyectos.show', $proyecto)
                ->with('info', 'El proyecto ya se encuentra en la última fase.');
        }
    }
}