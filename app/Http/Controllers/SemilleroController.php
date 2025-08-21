<?php

namespace App\Http\Controllers;

use App\Models\Semillero;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SemilleroController extends Controller
{
    private function checkAdminAccess()
    {
        $user = Auth::user();
        if ($user->role->nombre !== 'Administrador') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }
        return null;
    }

    public function index()
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $semilleros = Semillero::with(['director', 'proyectos'])->get();
        
        return view('admin.semilleros.index', compact('semilleros'));
    }

    public function create()
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        // Obtener directores disponibles (usuarios con rol Director)
        $directores = User::whereHas('role', function($query) {
            $query->where('nombre', 'Director');
        })->get();
        
        return view('admin.semilleros.create', compact('directores'));
    }

    public function store(Request $request)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:semilleros',
            'descripcion' => 'required|string',
            'director_id' => 'required|exists:users,id',
            'fecha_creacion' => 'required|date',
            'activo' => 'required|boolean'
        ]);

        Semillero::create($validated);

        return redirect()->route('admin.semilleros.index')
            ->with('success', 'Semillero creado exitosamente.');
    }

    public function show(Semillero $semillero)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $semillero->load(['director', 'proyectos.faseActual', 'proyectos.integrantes']);
        
        return view('admin.semilleros.show', compact('semillero'));
    }

    public function edit(Semillero $semillero)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $directores = User::whereHas('role', function($query) {
            $query->where('nombre', 'Director');
        })->get();
        
        return view('admin.semilleros.edit', compact('semillero', 'directores'));
    }

    public function update(Request $request, Semillero $semillero)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:semilleros,nombre,' . $semillero->id,
            'descripcion' => 'required|string',
            'director_id' => 'required|exists:users,id',
            'fecha_creacion' => 'required|date',
            'activo' => 'required|boolean'
        ]);

        $semillero->update($validated);

        return redirect()->route('admin.semilleros.index')
            ->with('success', 'Semillero actualizado exitosamente.');
    }

    public function destroy(Semillero $semillero)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        // Verificar si tiene proyectos asociados
        if ($semillero->proyectos()->count() > 0) {
            return redirect()->route('admin.semilleros.index')
                ->with('error', 'No se puede eliminar el semillero porque tiene proyectos asociados.');
        }
        
        $semillero->delete();

        return redirect()->route('admin.semilleros.index')
            ->with('success', 'Semillero eliminado exitosamente.');
    }
}