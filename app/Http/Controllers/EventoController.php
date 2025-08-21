<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Semillero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::with(['semillero'])
            ->orderBy('fecha_inicio', 'desc')
            ->paginate(15);
            
        return view('admin.eventos.index', compact('eventos'));
    }

    public function calendar()
    {
        $eventos = Evento::with(['semillero'])
            ->where('fecha_inicio', '>=', now())
            ->orderBy('fecha_inicio', 'asc')
            ->get();
            
        return view('admin.eventos.calendar', compact('eventos'));
    }

    public function create()
    {
        $semilleros = Semillero::where('activo', true)->get(); // Cambiar 'estado', 'Activo' por 'activo', true
        
        return view('admin.eventos.create', compact('semilleros'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'ubicacion' => 'required|string|max:255',
            'semillero_id' => 'required|exists:semilleros,id',
            'tipo' => 'required|in:Conferencia,Taller,Reunión,Presentación,Otro',
            'publico' => 'boolean'
        ]);

        $validated['publico'] = $request->has('publico');
        $validated['creado_por'] = Auth::id();

        Evento::create($validated);

        return redirect()->route('admin.eventos.index')
            ->with('success', 'Evento creado exitosamente.');
    }

    public function show(Evento $evento)
    {
        $evento->load(['semillero', 'creador']);
        
        return view('admin.eventos.show', compact('evento'));
    }

    public function edit(Evento $evento)
    {
        $semilleros = Semillero::where('activo', true)->get(); // Cambiar 'estado', 'Activo' por 'activo', true
        
        return view('admin.eventos.edit', compact('evento', 'semilleros'));
    }

    public function update(Request $request, Evento $evento)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'ubicacion' => 'required|string|max:255',
            'semillero_id' => 'required|exists:semilleros,id',
            'tipo' => 'required|in:Conferencia,Taller,Reunión,Presentación,Otro',
            'publico' => 'boolean'
        ]);

        $validated['publico'] = $request->has('publico');

        $evento->update($validated);

        return redirect()->route('admin.eventos.index')
            ->with('success', 'Evento actualizado exitosamente.');
    }

    public function destroy(Evento $evento)
    {
        $evento->delete();

        return redirect()->route('admin.eventos.index')
            ->with('success', 'Evento eliminado exitosamente.');
    }
}