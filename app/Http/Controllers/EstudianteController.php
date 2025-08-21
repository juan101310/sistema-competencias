<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Semillero;
use App\Models\Proyecto;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EstudianteController extends Controller
{
    private function checkEstudianteAccess()
    {
        $user = Auth::user();
        if ($user->role->nombre !== 'Estudiante') {
            return redirect()->route('estudiante.dashboard')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }
        return null;
    }

    public function dashboard()
    {
        $user = Auth::user();
        $semillero = $user->semillero;
        $proyectos = $user->proyectos()->with('faseActual')->get();
        $eventos = Evento::where('fecha_inicio', '>=', now())->orderBy('fecha_inicio')->take(5)->get();
        
        return view('estudiante.dashboard', compact('semillero', 'proyectos', 'eventos'));
    }

    // Consultar grupo de pertenencia
    public function miSemillero()
    {
        $redirect = $this->checkEstudianteAccess();
        if ($redirect) return $redirect;
        
        $user = Auth::user();
        $semillero = $user->semillero;
        
        if (!$semillero) {
            return view('estudiante.semillero', ['semillero' => null])
                ->with('info', 'No estás asignado a ningún semillero actualmente.');
        }
        
        $semillero->load(['director', 'integrantes.role', 'proyectos.faseActual']);
        
        return view('estudiante.semillero', compact('semillero'));
    }

    // Consultar proyectos del grupo
    public function misProyectos()
    {
        $redirect = $this->checkEstudianteAccess();
        if ($redirect) return $redirect;
        
        $user = Auth::user();
        $proyectos = $user->proyectos()->with(['semillero', 'faseActual', 'fases' => function($query) {
            $query->orderBy('orden', 'asc');
        }])->get();
        
        return view('estudiante.proyectos', compact('proyectos'));
    }

    // Ver detalles de un proyecto específico
    public function verProyecto(Proyecto $proyecto)
    {
        $redirect = $this->checkEstudianteAccess();
        if ($redirect) return $redirect;
        
        $user = Auth::user();
        
        // Verificar que el estudiante pertenece al proyecto
        if (!$user->proyectos()->where('proyectos.id', $proyecto->id)->exists()) {
            return redirect()->route('estudiante.proyectos')
                ->with('error', 'No tienes acceso a este proyecto.');
        }
        
        $proyecto->load(['semillero', 'faseActual', 'fases' => function($query) {
            $query->orderBy('orden', 'asc');
        }, 'integrantes']);
        
        return view('estudiante.proyecto-detalle', compact('proyecto'));
    }

    // Calendario de eventos institucionales
    public function calendario()
    {
        $redirect = $this->checkEstudianteAccess();
        if ($redirect) return $redirect;
        
        $eventos = Evento::where('fecha_inicio', '>=', now())
            ->orderBy('fecha_inicio', 'asc')
            ->get();
            
        return view('estudiante.calendario', compact('eventos'));
    }

    // Perfil del estudiante
    public function perfil()
    {
        $redirect = $this->checkEstudianteAccess();
        if ($redirect) return $redirect;
        
        $user = Auth::user();
        $user->load(['semillero', 'proyectos.faseActual', 'historialSemilleros']);
        
        return view('estudiante.perfil', compact('user'));
    }

    // Actualizar perfil
    public function actualizarPerfil(Request $request)
    {
        $redirect = $this->checkEstudianteAccess();
        if ($redirect) return $redirect;
        
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('estudiante.perfil')
            ->with('success', 'Perfil actualizado exitosamente.');
    }
}