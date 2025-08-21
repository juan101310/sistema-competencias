@extends('layouts.app')

@section('title', 'Calendario de Eventos - Director de Grupos')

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

.event-card {
    background: linear-gradient(135deg, var(--glass-green), rgba(40, 167, 69, 0.1));
    backdrop-filter: blur(20px);
    border: 2px solid var(--light-green);
    border-radius: 20px;
    padding: 25px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px var(--shadow-green);
    position: relative;
    overflow: hidden;
}

.event-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px var(--shadow-green);
    border-color: var(--primary-green);
}

.event-details {
    background: rgba(40, 167, 69, 0.05);
    padding: 15px;
    border-radius: 10px;
    border: 1px solid var(--light-green);
    margin-bottom: 20px;
}

.event-type {
    display: inline-block;
    background: rgba(40, 167, 69, 0.2);
    color: var(--primary-green);
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    border: 2px solid var(--primary-green);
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

.events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.event-card {
    background: linear-gradient(135deg, var(--glass-white), var(--glass-light));
    backdrop-filter: blur(20px);
    border: 2px solid var(--accent-gray);
    border-radius: 20px;
    padding: 25px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px var(--shadow-light);
    position: relative;
    overflow: hidden;
}

.event-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    border-color: var(--green-accent);
}

.event-date-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, var(--green-accent), #20C997);
    color: white;
    padding: 10px 15px;
    border-radius: 15px;
    text-align: center;
    font-weight: 600;
    min-width: 80px;
}

.event-day {
    font-size: 1.5rem;
    line-height: 1;
    margin: 0;
}

.event-month {
    font-size: 0.8rem;
    opacity: 0.9;
    margin: 0;
}

.event-header {
    margin-right: 100px;
    margin-bottom: 20px;
}

.event-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--dark-gray);
    margin: 0 0 10px 0;
    line-height: 1.3;
}

.event-type {
    display: inline-block;
    background: rgba(40, 167, 69, 0.1);
    color: var(--green-accent);
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    border: 1px solid var(--green-accent);
}

.event-description {
    color: var(--dark-gray);
    margin-bottom: 20px;
    line-height: 1.5;
}

.event-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 20px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--dark-gray);
    font-size: 0.9rem;
}

.detail-icon {
    color: var(--green-accent);
    width: 16px;
    text-align: center;
}

.event-location {
    background: rgba(33, 150, 243, 0.1);
    border: 1px solid #2196F3;
    border-radius: 10px;
    padding: 10px;
    text-align: center;
    color: #1976D2;
    font-weight: 600;
    margin-bottom: 15px;
}

.event-status {
    text-align: center;
    padding: 8px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
}

.status-proximo {
    background: rgba(255, 193, 7, 0.2);
    color: #F57C00;
    border: 1px solid #FFC107;
}

.status-hoy {
    background: rgba(244, 67, 54, 0.2);
    color: #D32F2F;
    border: 1px solid #F44336;
}

.status-esta-semana {
    background: rgba(40, 167, 69, 0.2);
    color: var(--green-accent);
    border: 1px solid var(--green-accent);
}

.empty-state {
    text-align: center;
    color: var(--dark-gray);
    padding: 60px 20px;
    background: linear-gradient(135deg, var(--glass-white), var(--glass-light));
    backdrop-filter: blur(20px);
    border: 2px solid var(--accent-gray);
    border-radius: 20px;
    box-shadow: 0 8px 32px var(--shadow-light);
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
    
    .events-grid {
        grid-template-columns: 1fr;
    }
    
    .event-details {
        grid-template-columns: 1fr;
    }
    
    .event-header {
        margin-right: 90px;
    }
    
    .event-date-badge {
        min-width: 70px;
        padding: 8px 12px;
    }
}
</style>

<div class="content-wrapper">
    <!-- Header -->
    <div class="header-section">
        <h1 class="page-title">Calendario de Eventos</h1>
        <p style="text-align: center; color: var(--dark-gray); font-size: 1.1rem; margin-top: 10px;">
            Eventos institucionales próximos
        </p>
    </div>

    <!-- Eventos -->
    @if($eventos->count() > 0)
        <div class="events-grid">
            @foreach($eventos as $evento)
                @php
                    $fechaInicio = \Carbon\Carbon::parse($evento->fecha_inicio);
                    $hoy = \Carbon\Carbon::today();
                    $esHoy = $fechaInicio->isToday();
                    $estaSemanana = $fechaInicio->isBetween($hoy, $hoy->copy()->addWeek());
                    
                    if ($esHoy) {
                        $statusClass = 'status-hoy';
                        $statusText = 'Hoy';
                    } elseif ($estaSemanana) {
                        $statusClass = 'status-esta-semana';
                        $statusText = 'Esta semana';
                    } else {
                        $statusClass = 'status-proximo';
                        $statusText = 'Próximo';
                    }
                @endphp
                
                <div class="event-card">
                    <div class="event-date-badge">
                        <div class="event-day">{{ $fechaInicio->format('d') }}</div>
                        <div class="event-month">{{ $fechaInicio->format('M') }}</div>
                    </div>
                    
                    <div class="event-header">
                        <h3 class="event-title">{{ $evento->titulo }}</h3>
                        <span class="event-type">{{ $evento->tipo ?? 'Evento' }}</span>
                    </div>
                    
                    <p class="event-description">
                        {{ Str::limit($evento->descripcion, 120) }}
                    </p>
                    
                    <div class="event-details">
                        <div class="detail-item">
                            <i class="fas fa-clock detail-icon"></i>
                            <span>{{ $fechaInicio->format('H:i') }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar detail-icon"></i>
                            <span>{{ $fechaInicio->format('d/m/Y') }}</span>
                        </div>
                        @if($evento->fecha_fin && $evento->fecha_fin != $evento->fecha_inicio)
                            <div class="detail-item">
                                <i class="fas fa-calendar-check detail-icon"></i>
                                <span>Hasta {{ \Carbon\Carbon::parse($evento->fecha_fin)->format('d/m/Y') }}</span>
                            </div>
                        @endif
                        <div class="detail-item">
                            <i class="fas fa-users detail-icon"></i>
                            <span>{{ $evento->organizador ?? 'SENA' }}</span>
                        </div>
                    </div>
                    
                    @if($evento->ubicacion)
                        <div class="event-location">
                            <i class="fas fa-map-marker-alt"></i> {{ $evento->ubicacion }}
                        </div>
                    @endif
                    
                    <div class="event-status {{ $statusClass }}">
                        <i class="fas fa-info-circle"></i> {{ $statusText }}
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-calendar-times" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.5;"></i>
            <h4>No hay eventos próximos</h4>
            <p>Los eventos institucionales aparecerán aquí cuando sean programados.</p>
        </div>
    @endif

    <!-- Botón de regreso -->
    <div class="text-center" style="margin-top: 30px;">
        <a href="{{ route('director.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Volver al Dashboard
        </a>
    </div>
</div>
@endsection