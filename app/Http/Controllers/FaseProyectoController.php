<?php

namespace App\Http\Controllers;

use App\Models\FaseProyecto;
use App\Models\Proyecto;
use App\Models\Semillero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FaseProyectoController extends Controller
{
    public function index(Proyecto $proyecto)
    {
        $user = Auth::user();
        
        // Verificar permisos
        if ($user->role->nombre === 'Director') {
            $semillero = Semillero::where('director_id', $user->id)->first();
            if (!$semillero || $proyecto->semillero_id !== $semillero->id) {
                return redirect()->route('proyectos.index')
                    ->with('error', 'No tienes permisos para ver las fases de este proyecto.');
            }
        }
        
        $fases = FaseProyecto::where('proyecto_id', $proyecto->id)
            ->orderBy('orden', 'asc')
            ->get();
            
        return view('fases.index', compact('proyecto', 'fases'));
    }
    
    public function create(Proyecto $proyecto)
    {
        $user = Auth::user();
        
        // Verificar permisos
        if ($user->role->nombre === 'Estudiante') {
            return redirect()->route('proyectos.show', $proyecto)
                ->with('error', 'No tienes permisos para crear fases.');
        }
        
        if ($user->role->nombre === 'Director') {
            $semillero = Semillero::where('director_id', $user->id)->first();
            if (!$semillero || $proyecto->semillero_id !== $semillero->id) {
                return redirect()->route('proyectos.show', $proyecto)
                    ->with('error', 'No tienes permisos para crear fases en este proyecto.');
            }
        }
        
        // Obtener el último orden para sugerir el siguiente
        $ultimaFase = FaseProyecto::where('proyecto_id', $proyecto->id)
            ->orderBy('orden', 'desc')
            ->first();
            
        $siguienteOrden = $ultimaFase ? $ultimaFase->orden + 1 : 1;
        
        return view('fases.create', compact('proyecto', 'siguienteOrden'));
    }
    
    public function store(Request $request, Proyecto $proyecto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'orden' => 'required|integer|min:1',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);
        
        $fase = new FaseProyecto($request->all());
        $fase->proyecto_id = $proyecto->id;
        $fase->save();
        
        return redirect()->route('fases.index', $proyecto)
            ->with('success', 'Fase creada exitosamente.');
    }
    
    public function edit(FaseProyecto $fase)
    {
        $user = Auth::user();
        $proyecto = $fase->proyecto;
        
        // Verificar permisos
        if ($user->role->nombre === 'Estudiante') {
            return redirect()->route('proyectos.show', $proyecto)
                ->with('error', 'No tienes permisos para editar fases.');
        }
        
        if ($user->role->nombre === 'Director') {
            $semillero = Semillero::where('director_id', $user->id)->first();
            if (!$semillero || $proyecto->semillero_id !== $semillero->id) {
                return redirect()->route('proyectos.show', $proyecto)
                    ->with('error', 'No tienes permisos para editar fases de este proyecto.');
            }
        }
        
        return view('fases.edit', compact('fase', 'proyecto'));
    }
    
    public function update(Request $request, FaseProyecto $fase)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'orden' => 'required|integer|min:1',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'completada' => 'boolean',
        ]);
        
        $fase->update($request->all());
        
        return redirect()->route('fases.index', $fase->proyecto)
            ->with('success', 'Fase actualizada exitosamente.');
    }
    
    public function destroy(FaseProyecto $fase)
    {
        $user = Auth::user();
        $proyecto = $fase->proyecto;
        
        // Verificar permisos
        if ($user->role->nombre === 'Estudiante') {
            return redirect()->route('proyectos.show', $proyecto)
                ->with('error', 'No tienes permisos para eliminar fases.');
        }
        
        if ($user->role->nombre === 'Director') {
            $semillero = Semillero::where('director_id', $user->id)->first();
            if (!$semillero || $proyecto->semillero_id !== $semillero->id) {
                return redirect()->route('proyectos.show', $proyecto)
                    ->with('error', 'No tienes permisos para eliminar fases de este proyecto.');
            }
        }
        
        // Verificar si es la fase actual del proyecto
        if ($proyecto->fase_actual_id === $fase->id) {
            return redirect()->route('fases.index', $proyecto)
                ->with('error', 'No se puede eliminar la fase actual del proyecto.');
        }
        
        $fase->delete();
        
        return redirect()->route('fases.index', $proyecto)
            ->with('success', 'Fase eliminada exitosamente.');
    }
    
    public function completar(FaseProyecto $fase)
    {
        $user = Auth::user();
        $proyecto = $fase->proyecto;
        
        // Verificar permisos
        if ($user->role->nombre === 'Estudiante') {
            return redirect()->route('proyectos.show', $proyecto)
                ->with('error', 'No tienes permisos para completar fases.');
        }
        
        if ($user->role->nombre === 'Director') {
            $semillero = Semillero::where('director_id', $user->id)->first();
            if (!$semillero || $proyecto->semillero_id !== $semillero->id) {
                return redirect()->route('proyectos.show', $proyecto)
                    ->with('error', 'No tienes permisos para completar fases de este proyecto.');
            }
        }
        
        $fase->completada = true;
        $fase->save();
        
        return redirect()->route('fases.index', $proyecto)
            ->with('success', 'Fase marcada como completada.');
    }
}