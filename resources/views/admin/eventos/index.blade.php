@extends('layouts.app')

@section('title', 'Gestión de Eventos')

@section('content')
<style>
:root {
    --sena-green-1: #1a5f1a;
    --sena-green-2: #2d7a2d;
    --sena-green-3: #39A900;
    --sena-green-4: #4bc20a;
    --sena-green-5: #7dd87d;
    --sena-white-1: #ffffff;
    --sena-white-2: #f8f9fa;
    --sena-white-3: #e9ecef;
    --sena-white-4: #dee2e6;
    --sena-white-5: #ced4da;
}

body {
    background: linear-gradient(135deg, var(--sena-green-1) 0%, var(--sena-green-2) 25%, var(--sena-green-3) 50%, var(--sena-green-4) 75%, var(--sena-green-5) 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
    overflow-x: hidden;
}

.navbar {
    background: rgba(255, 255, 255, 0.1) !important;
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.eventos-header {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    color: white;
    position: relative;
    overflow: hidden;
    animation: slideInDown 0.8s ease-out;
}

.eventos-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(57, 169, 0, 0.1) 0%, rgba(75, 194, 10, 0.1) 100%);
    z-index: -1;
}

.eventos-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.eventos-header p {
    font-size: 1.1rem;
    margin: 0.5rem 0 0 0;
    opacity: 0.9;
}

.search-filters-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    animation: slideInUp 0.8s ease-out 0.2s both;
}

.evento-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
    animation: fadeInUp 0.8s ease-out;
}

.evento-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 40px rgba(57, 169, 0, 0.3);
    border-color: rgba(57, 169, 0, 0.5);
}

.evento-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--sena-green-3), var(--sena-green-4));
    z-index: 1;
}

.evento-card .card-header {
    background: linear-gradient(135deg, rgba(57, 169, 0, 0.8) 0%, rgba(75, 194, 10, 0.8) 100%);
    border: none;
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 15px 15px 0 0;
}

.evento-card .card-body {
    background: transparent;
    color: white;
    padding: 1.5rem;
}

.evento-card .card-footer {
    background: rgba(255, 255, 255, 0.1);
    border: none;
    padding: 1rem 1.5rem;
    border-radius: 0 0 15px 15px;
}

.detail-item {
    display: flex;
    align-items: center;
    margin-bottom: 0.5rem;
    color: rgba(255, 255, 255, 0.9);
}

.detail-item i {
    color: var(--sena-green-4);
    margin-right: 0.5rem;
    width: 16px;
}

.btn-glassmorphism {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    border-radius: 10px;
    padding: 0.5rem 1rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-glassmorphism:hover {
    background: linear-gradient(135deg, rgba(57, 169, 0, 0.3) 0%, rgba(75, 194, 10, 0.3) 100%);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(57, 169, 0, 0.4);
    color: white;
    text-decoration: none;
}

.btn-glassmorphism.btn-success {
    background: linear-gradient(135deg, rgba(57, 169, 0, 0.8) 0%, rgba(75, 194, 10, 0.8) 100%);
}

.btn-glassmorphism.btn-success:hover {
    background: linear-gradient(135deg, rgba(57, 169, 0, 1) 0%, rgba(75, 194, 10, 1) 100%);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(57, 169, 0, 0.5);
}

.form-control, .form-select {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 10px;
    color: white;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    background: rgba(255, 255, 255, 0.2);
    border-color: var(--sena-green-4);
    box-shadow: 0 0 0 0.2rem rgba(57, 169, 0, 0.25);
    color: white;
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.7);
}

.input-group-text {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    border-radius: 10px 0 0 10px;
}

.empty-state {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 3rem;
    text-align: center;
    color: white;
    animation: fadeIn 1s ease-out;
}

.empty-state i {
    color: rgba(255, 255, 255, 0.6);
    margin-bottom: 1rem;
}

.empty-state h4 {
    color: white;
    margin-bottom: 1rem;
}

.empty-state p {
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 2rem;
}

.badge {
    background: rgba(255, 255, 255, 0.2) !important;
    color: white !important;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.pagination {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.1) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    padding: 1rem;
    margin-top: 2rem;
}

/* Floating Particles */
.eventos-wrapper::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 20% 80%, rgba(57, 169, 0, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(75, 194, 10, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(125, 216, 125, 0.1) 0%, transparent 50%);
    animation: float 20s ease-in-out infinite;
    pointer-events: none;
    z-index: -1;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(120deg); }
    66% { transform: translateY(20px) rotate(240deg); }
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@media (max-width: 768px) {
    .eventos-header h1 {
        font-size: 2rem;
    }
    
    .eventos-header {
        padding: 1.5rem;
        text-align: center;
    }
    
    .search-filters-card {
        padding: 1rem;
    }
    
    .evento-card {
        margin-bottom: 1rem;
    }
}
</style>

<div class="eventos-wrapper">
    <div class="container-fluid py-4">
        <!-- Header Premium con Glassmorphism -->
        <div class="eventos-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1><i class="fas fa-calendar-alt me-3"></i>Gestión de Eventos</h1>
                    <p>Administra y organiza todos los eventos institucionales</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('admin.eventos.create') }}" class="btn-glassmorphism btn-success">
                        <i class="fas fa-plus"></i> Nuevo Evento
                    </a>
                </div>
            </div>
        </div>

        <!-- Filtros y Búsqueda con Glassmorphism -->
        <div class="search-filters-card">
            <div class="row align-items-center g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" placeholder="Buscar eventos..." id="searchEvents">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterSemillero">
                        <option value="">Todos los semilleros</option>
                        @foreach(App\Models\Semillero::where('activo', true)->get() as $semillero)
                            <option value="{{ $semillero->id }}">{{ $semillero->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterTipo">
                        <option value="">Todos los tipos</option>
                        <option value="Conferencia">Conferencia</option>
                        <option value="Taller">Taller</option>
                        <option value="Reunión">Reunión</option>
                        <option value="Presentación">Presentación</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn-glassmorphism w-100">
                        <i class="fab fa-google"></i> Sincronizar
                    </button>
                </div>
            </div>
        </div>

        <!-- Lista de Eventos con Glassmorphism -->
        <div class="row">
            @forelse($eventos as $evento)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="evento-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-calendar-day me-2"></i>
                                {{ $evento->nombre }}
                            </h6>
                            <span class="badge">{{ $evento->tipo ?? 'Evento' }}</span>
                        </div>
                        <div class="card-body">
                            <p class="card-text mb-3">{{ Str::limit($evento->descripcion, 100) }}</p>
                            
                            <div class="evento-details">
                                <div class="detail-item">
                                    <i class="fas fa-clock"></i>
                                    <small>{{ $evento->fecha_inicio->format('d/m/Y H:i') }}</small>
                                    @if($evento->fecha_fin)
                                        <small class="text-muted"> - {{ $evento->fecha_fin->format('d/m/Y H:i') }}</small>
                                    @endif
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <small>{{ $evento->ubicacion }}</small>
                                </div>
                                
                                @if($evento->semillero)
                                    <div class="detail-item">
                                        <i class="fas fa-seedling"></i>
                                        <small>{{ $evento->semillero->nombre }}</small>
                                    </div>
                                @endif
                                
                                <div class="detail-item">
                                    <i class="fas fa-{{ $evento->publico ? 'globe' : 'lock' }}"></i>
                                    <small>{{ $evento->publico ? 'Público' : 'Privado' }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.eventos.show', $evento) }}" class="btn-glassmorphism flex-fill text-center">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.eventos.edit', $evento) }}" class="btn-glassmorphism flex-fill text-center">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.eventos.destroy', $evento) }}" method="POST" class="flex-fill">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-glassmorphism w-100" 
                                            onclick="return confirm('¿Eliminar este evento?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fas fa-calendar-times fa-4x"></i>
                        <h4>No hay eventos registrados</h4>
                        <p>Comienza creando tu primer evento institucional</p>
                        <a href="{{ route('admin.eventos.create') }}" class="btn-glassmorphism btn-success">
                            <i class="fas fa-plus me-2"></i>Crear Primer Evento
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Paginación con Glassmorphism -->
        @if($eventos->hasPages())
            <div class="d-flex justify-content-center">
                <div class="pagination">
                    {{ $eventos->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<script>
// Filtros dinámicos
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchEvents');
    const filterSemillero = document.getElementById('filterSemillero');
    const filterTipo = document.getElementById('filterTipo');
    const eventoCards = document.querySelectorAll('.evento-card');

    function filterEvents() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedSemillero = filterSemillero.value;
        const selectedTipo = filterTipo.value;

        eventoCards.forEach(card => {
            const cardParent = card.closest('.col-lg-6');
            const cardText = card.textContent.toLowerCase();
            const matchesSearch = cardText.includes(searchTerm);
            const matchesSemillero = !selectedSemillero || cardText.includes(selectedSemillero);
            const matchesTipo = !selectedTipo || cardText.includes(selectedTipo.toLowerCase());

            if (matchesSearch && matchesSemillero && matchesTipo) {
                cardParent.style.display = 'block';
                card.style.animation = 'fadeInUp 0.5s ease-out';
            } else {
                cardParent.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterEvents);
    filterSemillero.addEventListener('change', filterEvents);
    filterTipo.addEventListener('change', filterEvents);
});
</script>
@endsection