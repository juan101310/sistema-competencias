@extends('layouts.app')

@section('title', 'Historial de Integrantes - Director de Grupos')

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

.timeline-container {
    background: linear-gradient(135deg, var(--glass-green), rgba(40, 167, 69, 0.1));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 8px 32px var(--shadow-green);
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    background: rgba(40, 167, 69, 0.05);
    border: 2px solid var(--light-green);
    border-radius: 15px;
    padding: 20px;
    margin-left: 20px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px var(--shadow-green);
}

.timeline-item:hover {
    transform: translateX(5px);
    box-shadow: 0 8px 25px var(--shadow-green);
    border-color: var(--primary-green);
}

.member-duration {
    background: rgba(40, 167, 69, 0.2);
    border: 2px solid var(--primary-green);
    border-radius: 10px;
    padding: 10px;
    text-align: center;
    color: var(--primary-green);
    font-weight: 600;
}

.empty-state {
    text-align: center;
    color: var(--primary-green);
    padding: 60px 20px;
    background: linear-gradient(135deg, var(--glass-green), rgba(40, 167, 69, 0.1));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 20px;
    box-shadow: 0 8px 32px var(--shadow-green);
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, var(--green-accent), #20C997);
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
    background: rgba(255, 255, 255, 0.6);
    border: 1px solid var(--light-gray);
    border-radius: 15px;
    padding: 20px;
    margin-left: 20px;
    transition: all 0.3s ease;
}

.timeline-item:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    border-color: var(--green-accent);
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: -35px;
    top: 25px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--green-accent);
    border: 3px solid white;
    box-shadow: 0 0 0 3px var(--green-accent);
}

.timeline-item.inactive::before {
    background: #6C757D;
    box-shadow: 0 0 0 3px #6C757D;
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.member-name {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--dark-gray);
    margin: 0;
}

.member-status {
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 600;
}

.status-activo {
    background: linear-gradient(135deg, var(--green-accent), #20C997);
    color: white;
}

.status-inactivo {
    background: linear-gradient(135deg, #6C757D, #495057);
    color: white;
}

.member-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}

.info-item {
    color: var(--dark-gray);
}

.info-label {
    font-weight: 600;
    color: #6C757D;
    font-size: 0.9rem;
}

.info-value {
    font-size: 1rem;
    margin-top: 2px;
}

.member-duration {
    background: rgba(40, 167, 69, 0.1);
    border: 1px solid var(--green-accent);
    border-radius: 10px;
    padding: 10px;
    text-align: center;
    color: var(--green-accent);
    font-weight: 600;
}

.empty-state {
    text-align: center;
    color: var(--dark-gray);
    padding: 60px 20px;
}

.btn-back {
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
}

.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
    color: white;
    text-decoration: none;
}

@media (max-width: 768px) {
    .page-title {
        font-size: 2rem;
    }
    
    .timeline {
        padding-left: 20px;
    }
    
    .timeline-item {
        margin-left: 10px;
    }
    
    .member-info {
        grid-template-columns: 1fr;
    }
    
    .timeline-header {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<div class="content-wrapper">
    <!-- Header -->
    <div class="header-section">
        <h1 class="page-title">Historial de Integrantes</h1>
        @if($semillero)
            <p class="semillero-info">
                <strong>Semillero:</strong> {{ $semillero->nombre }}
            </p>
        @endif
    </div>

    <!-- Timeline de Historial -->
    <div class="timeline-container">
        @if($historial->count() > 0)
            <div class="timeline">
                @foreach($historial as $registro)
                    <div class="timeline-item {{ $registro->activo ? 'active' : 'inactive' }}">
                        <div class="timeline-header">
                            <h3 class="member-name">
                                <i class="fas fa-user"></i> {{ $registro->user->name }}
                            </h3>
                            <span class="member-status status-{{ $registro->activo ? 'activo' : 'inactivo' }}">
                                {{ $registro->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                        
                        <div class="member-info">
                            <div class="info-item">
                                <div class="info-label">Email:</div>
                                <div class="info-value">{{ $registro->user->email }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Fecha de Ingreso:</div>
                                <div class="info-value">
                                    <i class="fas fa-calendar-plus"></i> {{ $registro->fecha_ingreso->format('d/m/Y') }}
                                </div>
                            </div>
                            @if(!$registro->activo && $registro->fecha_salida)
                                <div class="info-item">
                                    <div class="info-label">Fecha de Salida:</div>
                                    <div class="info-value">
                                        <i class="fas fa-calendar-minus"></i> {{ $registro->fecha_salida->format('d/m/Y') }}
                                    </div>
                                </div>
                            @endif
                            <div class="info-item">
                                <div class="info-label">Rol:</div>
                                <div class="info-value">{{ $registro->user->role->nombre ?? 'Sin rol' }}</div>
                            </div>
                        </div>
                        
                        <div class="member-duration">
                            @if($registro->activo)
                                <i class="fas fa-clock"></i> 
                                Tiempo en el semillero: {{ $registro->fecha_ingreso->diffForHumans(null, true) }}
                            @else
                                <i class="fas fa-hourglass-end"></i> 
                                Duración en el semillero: {{ $registro->fecha_ingreso->diffInDays($registro->fecha_salida) }} días
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-history" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.5;"></i>
                <h4>No hay historial de integrantes</h4>
                <p>El historial aparecerá cuando se agreguen integrantes al semillero.</p>
            </div>
        @endif
    </div>

    <!-- Botón de regreso -->
    <div class="text-center" style="margin-top: 30px;">
        <a href="{{ route('director.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Volver al Dashboard
        </a>
    </div>
</div>
@endsection