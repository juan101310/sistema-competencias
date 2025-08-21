<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Semillero;
use App\Models\Proyecto;
use App\Models\Evento;
use App\Models\IntegranteHistorial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DirectorController extends Controller
{
    private function getSemilleroDirector()
    {
        $user = Auth::user();
        return Semillero::where('director_id', $user->id)->first();
    }

    private function checkDirectorAccess()
    {
        $user = Auth::user();
        if ($user->role->nombre !== 'Director') {
            return redirect()->route('director.dashboard')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }
        return null;
    }

    public function dashboard()
    {
        $semillero = $this->getSemilleroDirector();
        $proyectos = $semillero ? $semillero->proyectos()->with('faseActual')->get() : collect();
        $aprendices = $semillero ? $semillero->integrantes()->with('role')->get() : collect();
        $eventos = Evento::where('fecha_inicio', '>=', now())->orderBy('fecha_inicio')->take(5)->get();
        
        return view('director.dashboard', compact('semillero', 'proyectos', 'aprendices', 'eventos'));
    }

    // CRUD de Aprendices
    public function aprendicesIndex()
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $semillero = $this->getSemilleroDirector();
        if (!$semillero) {
            return redirect()->route('director.dashboard')
                ->with('error', 'No tienes un semillero asignado.');
        }
        
        $aprendices = $semillero->integrantes()->with('role')->get();
        
        return view('director.aprendices.index', compact('aprendices', 'semillero'));
    }

    public function aprendicesCreate()
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $semillero = $this->getSemilleroDirector();
        if (!$semillero) {
            return redirect()->route('director.dashboard')
                ->with('error', 'No tienes un semillero asignado.');
        }
        
        return view('director.aprendices.create', compact('semillero'));
    }

    public function aprendicesStore(Request $request)
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $semillero = $this->getSemilleroDirector();
        if (!$semillero) {
            return redirect()->route('director.dashboard')
                ->with('error', 'No tienes un semillero asignado.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 3, // Rol de Estudiante
            'semillero_id' => $semillero->id,
        ]);

        // Registrar en historial
        IntegranteHistorial::create([
            'user_id' => $user->id,
            'semillero_id' => $semillero->id,
            'fecha_ingreso' => now(),
            'activo' => true,
        ]);

        return redirect()->route('director.aprendices.index')
            ->with('success', 'Aprendiz agregado exitosamente.');
    }

    public function aprendicesShow(User $aprendiz)
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $semillero = $this->getSemilleroDirector();
        if (!$semillero || $aprendiz->semillero_id !== $semillero->id) {
            return redirect()->route('director.aprendices.index')
                ->with('error', 'No tienes permisos para ver este aprendiz.');
        }
        
        $aprendiz->load('proyectos', 'historialSemilleros');
        
        return view('director.aprendices.show', compact('aprendiz', 'semillero'));
    }

    public function aprendicesEdit(User $aprendiz)
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $semillero = $this->getSemilleroDirector();
        if (!$semillero || $aprendiz->semillero_id !== $semillero->id) {
            return redirect()->route('director.aprendices.index')
                ->with('error', 'No tienes permisos para editar este aprendiz.');
        }
        
        return view('director.aprendices.edit', compact('aprendiz', 'semillero'));
    }

    public function aprendicesUpdate(Request $request, User $aprendiz)
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $semillero = $this->getSemilleroDirector();
        if (!$semillero || $aprendiz->semillero_id !== $semillero->id) {
            return redirect()->route('director.aprendices.index')
                ->with('error', 'No tienes permisos para editar este aprendiz.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($aprendiz->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $aprendiz->update($userData);

        return redirect()->route('director.aprendices.index')
            ->with('success', 'Aprendiz actualizado exitosamente.');
    }

    public function aprendicesDestroy(User $aprendiz)
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $semillero = $this->getSemilleroDirector();
        if (!$semillero || $aprendiz->semillero_id !== $semillero->id) {
            return redirect()->route('director.aprendices.index')
                ->with('error', 'No tienes permisos para eliminar este aprendiz.');
        }
        
        // Marcar como inactivo en el historial en lugar de eliminar
        IntegranteHistorial::where('user_id', $aprendiz->id)
            ->where('semillero_id', $semillero->id)
            ->where('activo', true)
            ->update([
                'activo' => false,
                'fecha_salida' => now(),
            ]);
        
        // Remover del semillero
        $aprendiz->update(['semillero_id' => null]);

        return redirect()->route('director.aprendices.index')
            ->with('success', 'Aprendiz removido del semillero exitosamente.');
    }

    // Historial de Integrantes
    public function historialIntegrantes()
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $semillero = $this->getSemilleroDirector();
        if (!$semillero) {
            return redirect()->route('director.dashboard')
                ->with('error', 'No tienes un semillero asignado.');
        }
        
        $historial = IntegranteHistorial::where('semillero_id', $semillero->id)
            ->with('user')
            ->orderBy('fecha_ingreso', 'desc')
            ->get();
        
        return view('director.historial', compact('historial', 'semillero'));
    }

    // Proyectos del Director
    public function proyectosIndex()
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $semillero = $this->getSemilleroDirector();
        if (!$semillero) {
            return redirect()->route('director.dashboard')
                ->with('error', 'No tienes un semillero asignado.');
        }
        
        $proyectos = $semillero->proyectos()->with(['faseActual', 'integrantes'])->get();
        
        return view('director.proyectos.index', compact('proyectos', 'semillero'));
    }

    // Calendario de Eventos
    public function calendario()
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        $eventos = Evento::where('fecha_inicio', '>=', now())
            ->orderBy('fecha_inicio', 'asc')
            ->get();
            
        return view('director.calendario', compact('eventos'));
    }

    public function mostrarBusquedaGrupo()
    {
        $redirect = $this->checkDirectorAccess();
        if ($redirect) return $redirect;
        
        return view('director.aprendices.buscar-grupo');
    }

    public function buscarGrupo(Request $request)
    {
        $cedula = $request->input('cedula');
        
        if (!$cedula) {
            return response()->json(['error' => 'Número de cédula requerido'], 400);
        }
        
        $usuario = User::where('cedula', $cedula)
                       ->with(['role', 'semillero.director'])
                       ->first();
        
        if (!$usuario) {
            return response()->json(['error' => 'No se encontró ningún usuario con esa cédula'], 404);
        }
        
        $grupoInfo = [
            'usuario' => [
                'nombre' => $usuario->name,
                'cedula' => $usuario->cedula,
                'email' => $usuario->email,
                'rol' => $usuario->role->nombre ?? 'Sin rol'
            ],
            'grupo' => null
        ];
        
        if ($usuario->semillero) {
            $grupoInfo['grupo'] = [
                'nombre' => $usuario->semillero->nombre,
                'descripcion' => $usuario->semillero->descripcion,
                'director' => $usuario->semillero->director->name ?? 'Sin director',
                'fecha_creacion' => $usuario->semillero->fecha_creacion->format('d/m/Y'),
                'activo' => $usuario->semillero->activo ? 'Activo' : 'Inactivo'
            ];
        }
        
        return response()->json([
            'success' => true,
            'data' => $grupoInfo
        ]);
    }
}