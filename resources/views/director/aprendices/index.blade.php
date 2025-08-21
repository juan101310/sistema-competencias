@extends('layouts.app')

@section('title', 'Gestión de Aprendices - Director de Grupos')

@section('content')
<style>
:root {
    --primary-white: #FFFFFF;
    --secondary-white: #F8F9FA;
    --accent-gray: #E9ECEF;
    --light-gray: #DEE2E6;
    --dark-gray: #495057;
    --glass-white: rgba(255, 255, 255, 0.25);
    --glass-light: rgba(255, 255, 255, 0.15);
    --glass-green: rgba(40, 167, 69, 0.25);
    --light-green: rgba(40, 167, 69, 0.3);
    --primary-green: #28A745;
    --secondary-green: #20C997;
    --shadow-light: rgba(0, 0, 0, 0.1);
    --shadow-green: rgba(40, 167, 69, 0.2);
    --green-accent: #28A745;
}

body {
    background: linear-gradient(-45deg, rgba(40, 167, 69, 0.1), rgba(32, 201, 151, 0.1), #E9ECEF, rgba(40, 167, 69, 0.15)) !important;
    background-size: 400% 400% !important;
    animation: gradientShift 15s ease infinite !important;
    min-height: 100vh !important;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.content-wrapper {
    padding: 20px;
    margin-top: 80px;
}

.header-section {
    background: linear-gradient(135deg, var(--glass-green), rgba(40, 167, 69, 0.3));
    backdrop-filter: blur(20px);
    border: 2px solid var(--primary-green);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px var(--shadow-green);
}

.page-title {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin: 0;
    text-align: center;
}

.semillero-info {
    text-align: center;
    color: var(--primary-green);
    font-size: 1.1rem;
    margin-top: 10px;
    font-weight: 600;
}

.actions-section {
    background: linear-gradient(135deg, var(--glass-green), rgba(40, 167, 69, 0.2));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px var(--shadow-green);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-create {
    background: linear-gradient(135deg, var(--green-accent), #20C997);
    color: white;
    border: 2px solid var(--green-accent);
    border-radius: 25px;
    padding: 12px 25px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px var(--shadow-green);
}

.btn-create:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
    color: white;
    text-decoration: none;
    background: linear-gradient(135deg, #20C997, var(--green-accent));
}

.table-container {
    background: linear-gradient(135deg, var(--glass-green), rgba(40, 167, 69, 0.15));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 8px 32px var(--shadow-green);
}

.table {
    background: transparent;
    color: var(--primary-green);
}

.table th {
    background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
    color: white;
    border: none;
    font-weight: 600;
    padding: 15px;
}

.table td {
    background: rgba(40, 167, 69, 0.05);
    border: 1px solid var(--light-green);
    padding: 15px;
    vertical-align: middle;
    color: var(--dark-gray);
}

.table tbody tr:hover {
    background: rgba(40, 167, 69, 0.1);
}

.btn-action {
    padding: 8px 15px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    margin: 0 2px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.btn-view {
    background: linear-gradient(135deg, #2196F3, #1976D2);
    color: white;
    border-color: #64B5F6;
}

.btn-edit {
    background: linear-gradient(135deg, #FF9800, #F57C00);
    color: white;
    border-color: #FFB74D;
}

.btn-delete {
    background: linear-gradient(135deg, #F44336, #D32F2F);
    color: white;
    border-color: #EF5350;
}

.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    color: white;
    text-decoration: none;
}

.alert {
    border-radius: 15px;
    border: 2px solid;
    backdrop-filter: blur(10px);
    margin-bottom: 20px;
}

.alert-success {
    background: linear-gradient(135deg, rgba(40, 167, 69, 0.2), rgba(32, 201, 151, 0.2));
    border-color: var(--green-accent);
    color: var(--primary-green);
    box-shadow: 0 4px 15px var(--shadow-green);
}

.badge-success {
    background: linear-gradient(135deg, var(--green-accent), #20C997);
    color: white;
    box-shadow: 0 2px 8px var(--shadow-green);
}

.badge-secondary {
    background: linear-gradient(135deg, #6C757D, #495057);
    color: white;
}

@media (max-width: 768px) {
    .page-title {
        font-size: 2rem;
    }
    
    .actions-section {
        flex-direction: column;
        gap: 15px;
    }
    
    .table-responsive {
        border-radius: 15px;
    }
}
</style>

<div class="content-wrapper">
    <!-- Header -->
    <div class="header-section">
        <h1 class="page-title">Gestión de Aprendices</h1>
        @if($semillero)
            <p class="semillero-info">
                <strong>Semillero:</strong> {{ $semillero->nombre }}
            </p>
        @endif
    </div>

    <!-- Alertas -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Acciones -->
    <div class="actions-section">
        <div>
            <h5 style="color: var(--primary-green); margin: 0;">
                <i class="fas fa-users"></i> Total de Aprendices: {{ $aprendices->count() }}
            </h5>
        </div>
        <a href="{{ route('director.aprendices.create') }}" class="btn-create">
            <i class="fas fa-plus"></i> Agregar Nuevo Aprendiz
        </a>
    </div>

    <!-- Tabla de Aprendices -->
    <div class="table-container">
        @if($aprendices->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-user"></i> Nombre</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-user-tag"></i> Rol</th>
                            <th><i class="fas fa-calendar"></i> Fecha Ingreso</th>
                            <th><i class="fas fa-toggle-on"></i> Estado</th>
                            <th><i class="fas fa-cogs"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($aprendices as $aprendiz)
                            <tr>
                                <td>
                                    <strong>{{ $aprendiz->name }}</strong>
                                </td>
                                <td>{{ $aprendiz->email }}</td>
                                <td>
                                    <span class="badge badge-success">
                                        {{ $aprendiz->role->nombre ?? 'Sin rol' }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $historial = $aprendiz->historialSemilleros->where('semillero_id', $semillero->id)->where('activo', true)->first();
                                    @endphp
                                    {{ $historial ? $historial->fecha_ingreso->format('d/m/Y') : 'N/A' }}
                                </td>
                                <td>
                                    @if($aprendiz->semillero_id == $semillero->id)
                                        <span class="badge badge-success">
                                            <i class="fas fa-check"></i> Activo
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-times"></i> Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('director.aprendices.show', $aprendiz) }}" class="btn-action btn-view">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('director.aprendices.edit', $aprendiz) }}" class="btn-action btn-edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('director.aprendices.destroy', $aprendiz) }}" style="display: inline;" onsubmit="return confirm('¿Estás seguro de remover este aprendiz del semillero?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" style="border: none;">
                                            <i class="fas fa-user-minus"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center" style="color: var(--primary-green); padding: 40px;">
                <i class="fas fa-users" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.5;"></i>
                <h4>No hay aprendices registrados</h4>
                <p>Comienza agregando tu primer aprendiz al semillero.</p>
                <a href="{{ route('director.aprendices.create') }}" class="btn-create">
                    <i class="fas fa-plus"></i> Agregar Primer Aprendiz
                </a>
            </div>
        @endif
    </div>

    <!-- Botón de regreso -->
    <div class="text-center" style="margin-top: 30px;">
        <a href="{{ route('director.dashboard') }}" class="btn-create">
            <i class="fas fa-arrow-left"></i> Volver al Dashboard
        </a>
    </div>
</div>
@endsection