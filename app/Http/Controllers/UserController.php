<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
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
        
        $users = User::with('role')->orderBy('name')->get();
        
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $roles = Role::all();
        
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario creado exitosamente.');
    }

    public function show(User $user)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $user->load('role', 'semillerosComoDirector', 'eventosCreados');
        
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $roles = Role::all();
        
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy(User $user)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        // Verificar que no sea el usuario actual
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'No puedes eliminar tu propio usuario.');
        }
        
        // Verificar si el usuario tiene semilleros asignados
        if ($user->semillerosComoDirector()->count() > 0) {
            return redirect()->route('admin.users.index')
                ->with('error', 'No se puede eliminar el usuario porque tiene semilleros asignados.');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario eliminado exitosamente.');
    }

    public function toggleStatus(User $user)
    {
        $redirect = $this->checkAdminAccess();
        if ($redirect) return $redirect;
        
        // Verificar que no sea el usuario actual
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'No puedes cambiar el estado de tu propio usuario.');
        }
        
        // Aquí podrías implementar un campo 'active' en la tabla users
        // Por ahora solo retornamos un mensaje
        return redirect()->route('admin.users.index')
            ->with('info', 'Funcionalidad de activar/desactivar usuario pendiente de implementar.');
    }
}