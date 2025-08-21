<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\FaseProyectoController;
use App\Http\Controllers\PasswordRecoveryController;
use App\Http\Controllers\SemilleroController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DirectorController;
use App\Http\Controllers\EstudianteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas por autenticación
Route::middleware('auth')->group(function () {
    // Rutas para administradores
    Route::middleware('role:Administrador')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
        
        // Rutas para gestión de usuarios
        Route::resource('admin/users', UserController::class, [
            'names' => [
                'index' => 'admin.users.index',
                'create' => 'admin.users.create',
                'store' => 'admin.users.store',
                'show' => 'admin.users.show',
                'edit' => 'admin.users.edit',
                'update' => 'admin.users.update',
                'destroy' => 'admin.users.destroy'
            ]
        ]);
        
        // Rutas para gestión de semilleros
        Route::resource('admin/semilleros', SemilleroController::class, [
            'names' => [
                'index' => 'admin.semilleros.index',
                'create' => 'admin.semilleros.create',
                'store' => 'admin.semilleros.store',
                'show' => 'admin.semilleros.show',
                'edit' => 'admin.semilleros.edit',
                'update' => 'admin.semilleros.update',
                'destroy' => 'admin.semilleros.destroy'
            ]
        ]);
        
        // Rutas para gestión de eventos
        Route::resource('admin/eventos', EventoController::class, [
            'names' => [
                'index' => 'admin.eventos.index',
                'create' => 'admin.eventos.create',
                'store' => 'admin.eventos.store',
                'show' => 'admin.eventos.show',
                'edit' => 'admin.eventos.edit',
                'update' => 'admin.eventos.update',
                'destroy' => 'admin.eventos.destroy'
            ]
        ]);
        
        // Ruta específica para calendario de eventos
        Route::get('/admin/eventos/calendar', [EventoController::class, 'calendar'])->name('admin.eventos.calendar');
        
        // Rutas para reportes
        Route::get('/admin/reportes', [ReporteController::class, 'index'])->name('admin.reportes.index');
        Route::get('/admin/reportes/proyectos', [ReporteController::class, 'proyectos'])->name('admin.reportes.proyectos');
        Route::get('/admin/reportes/fases', [ReporteController::class, 'fases'])->name('admin.reportes.fases');
        Route::get('/admin/reportes/proyectos-por-fase', [ReporteController::class, 'proyectosPorFase'])->name('admin.reportes.proyectos-por-fase');
    });

    // Rutas para directores
    Route::middleware(['auth', 'role:Director'])->prefix('director')->name('director.')->group(function () {
        Route::get('/director/dashboard', [DirectorController::class, 'dashboard'])->name('director.dashboard');
        
        // CRUD de Aprendices
        Route::get('/director/aprendices', [DirectorController::class, 'aprendicesIndex'])->name('director.aprendices.index');
        Route::get('/director/aprendices/buscar', [DirectorController::class, 'mostrarBusqueda'])->name('director.aprendices.buscar');
        Route::get('/director/aprendices/buscar-grupo', [DirectorController::class, 'mostrarBusquedaGrupo'])->name('director.aprendices.buscar-grupo');
        Route::get('/director/aprendices/create', [DirectorController::class, 'aprendicesCreate'])->name('director.aprendices.create');
        Route::post('/director/aprendices', [DirectorController::class, 'aprendicesStore'])->name('director.aprendices.store');
        Route::get('/director/aprendices/{aprendiz}', [DirectorController::class, 'aprendicesShow'])->name('director.aprendices.show');
        Route::get('/director/aprendices/{aprendiz}/edit', [DirectorController::class, 'aprendicesEdit'])->name('director.aprendices.edit');
        Route::put('/director/aprendices/{aprendiz}', [DirectorController::class, 'aprendicesUpdate'])->name('director.aprendices.update');
        Route::delete('/director/aprendices/{aprendiz}', [DirectorController::class, 'aprendicesDestroy'])->name('director.aprendices.destroy');
        
        // Historial de integrantes
        Route::get('/director/historial', [DirectorController::class, 'historialIntegrantes'])->name('director.historial');
        
        // Proyectos del director
        Route::get('/director/proyectos', [DirectorController::class, 'proyectosIndex'])->name('director.proyectos.index');
        Route::post('/director/buscar-cedula', [DirectorController::class, 'buscarPorCedula'])->name('director.buscar.cedula');
        Route::post('/director/buscar-grupo', [DirectorController::class, 'buscarGrupo'])->name('director.buscar.grupo');
        
        // Calendario
        Route::get('/director/calendario', [DirectorController::class, 'calendario'])->name('director.calendario');
    });
    
    // Rutas para estudiantes
    Route::middleware('role:Estudiante')->group(function () {
        Route::get('/estudiante/dashboard', [EstudianteController::class, 'dashboard'])->name('estudiante.dashboard');
        
        // Consultas del estudiante
        Route::get('/estudiante/mi-semillero', [EstudianteController::class, 'miSemillero'])->name('estudiante.semillero');
        Route::get('/estudiante/mis-proyectos', [EstudianteController::class, 'misProyectos'])->name('estudiante.proyectos');
        Route::get('/estudiante/proyecto/{proyecto}', [EstudianteController::class, 'verProyecto'])->name('estudiante.proyecto.show');
        Route::get('/estudiante/calendario', [EstudianteController::class, 'calendario'])->name('estudiante.calendario');
        
        // Perfil
        Route::get('/estudiante/perfil', [EstudianteController::class, 'perfil'])->name('estudiante.perfil');
        Route::put('/estudiante/perfil', [EstudianteController::class, 'actualizarPerfil'])->name('estudiante.perfil.update');
    });

    // Rutas de proyectos (accesibles para todos los roles)
    Route::resource('proyectos', ProyectoController::class);
    Route::post('/proyectos/{proyecto}/avanzar-fase', [ProyectoController::class, 'avanzarFase'])->name('proyectos.avanzar-fase');

    // Rutas de fases de proyecto
    Route::get('/proyectos/{proyecto}/fases', [FaseProyectoController::class, 'index'])->name('fases.index');
    Route::get('/proyectos/{proyecto}/fases/create', [FaseProyectoController::class, 'create'])->name('fases.create');
    Route::post('/proyectos/{proyecto}/fases', [FaseProyectoController::class, 'store'])->name('fases.store');
    Route::get('/fases/{fase}/edit', [FaseProyectoController::class, 'edit'])->name('fases.edit');
    Route::put('/fases/{fase}', [FaseProyectoController::class, 'update'])->name('fases.update');
    Route::delete('/fases/{fase}', [FaseProyectoController::class, 'destroy'])->name('fases.destroy');
    Route::patch('/fases/{fase}/completar', [FaseProyectoController::class, 'completar'])->name('fases.completar');
});

// Rutas para recuperación de contraseña con preguntas de seguridad
Route::get('/password/recovery', [PasswordRecoveryController::class, 'showEmailForm'])->name('password.recovery');
Route::post('/password/recovery/verify-email', [PasswordRecoveryController::class, 'verifyEmail'])->name('password.recovery.verify-email');
Route::post('/password/recovery/verify-answers', [PasswordRecoveryController::class, 'verifyAnswers'])->name('password.recovery.verify-answers');
Route::post('/password/recovery/reset', [PasswordRecoveryController::class, 'resetPassword'])->name('password.recovery.reset');
