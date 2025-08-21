@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <!-- Header Card Premium -->
            <div class="header-card mb-5">
                <div class="header-content">
                    <div class="header-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <div class="header-text">
                        <h1 class="header-title">Crear Nuevo Semillero</h1>
                        <p class="header-subtitle">Registra un nuevo semillero de investigación con información detallada</p>
                    </div>
                    <div class="header-decoration">
                        <div class="decoration-circle circle-1"></div>
                        <div class="decoration-circle circle-2"></div>
                        <div class="decoration-circle circle-3"></div>
                    </div>
                </div>
            </div>

            <!-- Form Card Premium -->
            <div class="form-card">
                <div class="form-header">
                    <h3 class="form-title">
                        <i class="fas fa-edit me-2"></i>
                        Información del Semillero
                    </h3>
                    <div class="progress-indicator">
                        <div class="progress-step active">1</div>
                        <div class="progress-line"></div>
                        <div class="progress-step">2</div>
                    </div>
                </div>
                
                <div class="form-body">
                    <form action="{{ route('admin.semilleros.store') }}" method="POST" id="semilleroForm">
                        @csrf
                        
                        <div class="form-grid">
                            <!-- Nombre del Semillero -->
                            <div class="form-group full-width">
                                <label for="nombre" class="form-label">
                                    <span class="label-icon">
                                        <i class="fas fa-tag"></i>
                                    </span>
                                    <span class="label-text">Nombre del Semillero</span>
                                    <span class="label-required">*</span>
                                </label>
                                <div class="input-wrapper">
                                    <input type="text" 
                                           class="form-input @error('nombre') error @enderror" 
                                           id="nombre" 
                                           name="nombre" 
                                           value="{{ old('nombre') }}"
                                           placeholder="Ej: Semillero de Innovación Tecnológica"
                                           required>
                                    <div class="input-focus-border"></div>
                                </div>
                                @error('nombre')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Descripción -->
                            <div class="form-group full-width">
                                <label for="descripcion" class="form-label">
                                    <span class="label-icon">
                                        <i class="fas fa-align-left"></i>
                                    </span>
                                    <span class="label-text">Descripción</span>
                                    <span class="label-required">*</span>
                                </label>
                                <div class="textarea-wrapper">
                                    <textarea class="form-textarea @error('descripcion') error @enderror" 
                                              id="descripcion" 
                                              name="descripcion" 
                                              rows="4"
                                              placeholder="Describe los objetivos, metodología y alcance del semillero de investigación..."
                                              required>{{ old('descripcion') }}</textarea>
                                    <div class="textarea-focus-border"></div>
                                    <div class="character-counter">
                                        <span id="charCount">0</span>/500 caracteres
                                    </div>
                                </div>
                                @error('descripcion')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Director -->
                            <div class="form-group half-width">
                                <label for="director_id" class="form-label">
                                    <span class="label-icon">
                                        <i class="fas fa-user-tie"></i>
                                    </span>
                                    <span class="label-text">Director</span>
                                    <span class="label-required">*</span>
                                </label>
                                <div class="select-wrapper">
                                    <select class="form-select @error('director_id') error @enderror" 
                                            id="director_id" 
                                            name="director_id" 
                                            required>
                                        <option value="">Seleccione un director</option>
                                        @foreach($directores as $director)
                                            <option value="{{ $director->id }}" {{ old('director_id') == $director->id ? 'selected' : '' }}>
                                                {{ $director->name }} - {{ $director->email }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="select-arrow">
                                        <i class="fas fa-chevron-down"></i>
                                    </div>
                                </div>
                                @error('director_id')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Fecha de Creación -->
                            <div class="form-group half-width">
                                <label for="fecha_creacion" class="form-label">
                                    <span class="label-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <span class="label-text">Fecha de Creación</span>
                                    <span class="label-required">*</span>
                                </label>
                                <div class="input-wrapper">
                                    <input type="date" 
                                           class="form-input @error('fecha_creacion') error @enderror" 
                                           id="fecha_creacion" 
                                           name="fecha_creacion" 
                                           value="{{ old('fecha_creacion', date('Y-m-d')) }}"
                                           required>
                                    <div class="input-focus-border"></div>
                                </div>
                                @error('fecha_creacion')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Estado Activo -->
                            <div class="form-group full-width">
                                <div class="toggle-section">
                                    <div class="toggle-info">
                                        <label class="form-label mb-1">
                                            <span class="label-icon">
                                                <i class="fas fa-toggle-on"></i>
                                            </span>
                                            <span class="label-text">Estado del Semillero</span>
                                        </label>
                                        <p class="toggle-description">Un semillero activo puede recibir nuevos proyectos e integrantes</p>
                                    </div>
                                    <div class="toggle-wrapper">
                                        <input type="checkbox" 
                                               id="activo" 
                                               name="activo" 
                                               value="1"
                                               class="toggle-input"
                                               {{ old('activo', '1') ? 'checked' : '' }}>
                                        <label for="activo" class="toggle-label">
                                            <span class="toggle-slider">
                                                <span class="toggle-button"></span>
                                            </span>
                                            <span class="toggle-text">Semillero Activo</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions">
                            <a href="{{ route('admin.semilleros.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                <span>Cancelar</span>
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                <span>Crear Semillero</span>
                                <div class="btn-ripple"></div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Variables CSS Premium */
:root {
    --primary-gradient: linear-gradient(135deg, #39A900 0%, #2C5234 100%);
    --secondary-gradient: linear-gradient(135deg, #4BC914 0%, #39A900 100%);
    --glass-bg: rgba(255, 255, 255, 0.95);
    --glass-border: rgba(255, 255, 255, 0.3);
    --shadow-soft: 0 10px 40px rgba(0, 0, 0, 0.1);
    --shadow-hover: 0 20px 60px rgba(0, 0, 0, 0.15);
    --border-radius: 20px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --text-primary: #2d3748;
    --text-secondary: #718096;
    --success-color: #39A900;
    --error-color: #e53e3e;
}

/* Header Card Premium */
.header-card {
    background: var(--primary-gradient);
    border-radius: var(--border-radius);
    padding: 2.5rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-soft);
    margin-bottom: 2rem;
}

.header-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    animation: headerShine 3s infinite;
}

@keyframes headerShine {
    0% { left: -100%; }
    100% { left: 100%; }
}

.header-content {
    display: flex;
    align-items: center;
    gap: 2rem;
    position: relative;
    z-index: 2;
}

.header-icon {
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
    animation: iconFloat 3s ease-in-out infinite;
}

@keyframes iconFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.header-icon i {
    font-size: 2.5rem;
    color: white;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.header-text {
    flex: 1;
}

.header-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: white;
    margin: 0 0 0.5rem 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    letter-spacing: -0.02em;
}

.header-subtitle {
    font-size: 1.1rem;
    color: rgba(255, 255, 255, 0.9);
    margin: 0;
    font-weight: 400;
}

.header-decoration {
    position: absolute;
    right: 2rem;
    top: 50%;
    transform: translateY(-50%);
}

.decoration-circle {
    width: 20px;
    height: 20px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    margin-bottom: 1rem;
    animation: decorationPulse 2s ease-in-out infinite;
}

.circle-1 { animation-delay: 0s; }
.circle-2 { animation-delay: 0.5s; }
.circle-3 { animation-delay: 1s; }

@keyframes decorationPulse {
    0%, 100% { opacity: 0.3; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.2); }
}

/* Form Card Premium */
.form-card {
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-soft);
    overflow: hidden;
    transition: var(--transition);
}

.form-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.form-header {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    padding: 2rem;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.form-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
    display: flex;
    align-items: center;
}

.form-title i {
    color: var(--success-color);
}

.progress-indicator {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.progress-step {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: #64748b;
    transition: var(--transition);
}

.progress-step.active {
    background: var(--success-color);
    color: white;
    box-shadow: 0 0 20px rgba(57, 169, 0, 0.3);
}

.progress-line {
    width: 60px;
    height: 2px;
    background: #e2e8f0;
    border-radius: 1px;
}

.form-body {
    padding: 3rem;
}

/* Form Grid */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 3rem;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group.half-width {
    grid-column: span 1;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .form-group.half-width {
        grid-column: 1;
    }
}

/* Form Labels */
.form-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
}

.label-icon {
    width: 24px;
    height: 24px;
    background: linear-gradient(135deg, var(--success-color), #4BC914);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.8rem;
}

.label-required {
    color: var(--error-color);
    font-weight: 700;
}

/* Form Inputs */
.input-wrapper {
    position: relative;
}

.form-input {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    background: white;
    transition: var(--transition);
    outline: none;
}

.form-input:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(57, 169, 0, 0.1);
}

.form-input.error {
    border-color: var(--error-color);
    box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1);
}

.input-focus-border {
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: var(--success-color);
    transition: var(--transition);
    transform: translateX(-50%);
}

.form-input:focus + .input-focus-border {
    width: 100%;
}

/* Textarea */
.textarea-wrapper {
    position: relative;
}

.form-textarea {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    background: white;
    transition: var(--transition);
    outline: none;
    resize: vertical;
    min-height: 120px;
    font-family: inherit;
}

.form-textarea:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(57, 169, 0, 0.1);
}

.form-textarea.error {
    border-color: var(--error-color);
    box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1);
}

.textarea-focus-border {
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: var(--success-color);
    transition: var(--transition);
    transform: translateX(-50%);
}

.form-textarea:focus + .textarea-focus-border {
    width: 100%;
}

.character-counter {
    position: absolute;
    bottom: 0.5rem;
    right: 1rem;
    font-size: 0.8rem;
    color: var(--text-secondary);
    background: rgba(255, 255, 255, 0.9);
    padding: 0.25rem 0.5rem;
    border-radius: 6px;
    backdrop-filter: blur(5px);
}

/* Select */
.select-wrapper {
    position: relative;
}

.form-select {
    width: 100%;
    padding: 1rem 3rem 1rem 1.25rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    background: white;
    transition: var(--transition);
    outline: none;
    appearance: none;
    cursor: pointer;
}

.form-select:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(57, 169, 0, 0.1);
}

.form-select.error {
    border-color: var(--error-color);
    box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1);
}

.select-arrow {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-secondary);
    pointer-events: none;
    transition: var(--transition);
}

.form-select:focus + .select-arrow {
    color: var(--success-color);
    transform: translateY(-50%) rotate(180deg);
}

/* Toggle Switch */
.toggle-section {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 2rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 12px;
    border: 1px solid rgba(226, 232, 240, 0.5);
}

.toggle-info {
    flex: 1;
}

.toggle-description {
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin: 0;
    line-height: 1.5;
}

.toggle-wrapper {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.toggle-input {
    display: none;
}

.toggle-label {
    display: flex;
    align-items: center;
    gap: 1rem;
    cursor: pointer;
    user-select: none;
}

.toggle-slider {
    width: 60px;
    height: 32px;
    background: #cbd5e0;
    border-radius: 16px;
    position: relative;
    transition: var(--transition);
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
}

.toggle-button {
    width: 28px;
    height: 28px;
    background: white;
    border-radius: 50%;
    position: absolute;
    top: 2px;
    left: 2px;
    transition: var(--transition);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.toggle-input:checked + .toggle-label .toggle-slider {
    background: var(--success-color);
    box-shadow: 0 0 20px rgba(57, 169, 0, 0.3);
}

.toggle-input:checked + .toggle-label .toggle-button {
    transform: translateX(28px);
}

.toggle-text {
    font-weight: 600;
    color: var(--text-primary);
}

/* Error Messages */
.error-message {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--error-color);
    font-size: 0.85rem;
    margin-top: 0.5rem;
    padding: 0.5rem 0.75rem;
    background: rgba(229, 62, 62, 0.1);
    border-radius: 8px;
    border-left: 3px solid var(--error-color);
}

/* Action Buttons */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(226, 232, 240, 0.5);
}

.btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.btn-secondary {
    background: #f1f5f9;
    color: var(--text-primary);
    border: 2px solid #e2e8f0;
}

.btn-secondary:hover {
    background: #e2e8f0;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.btn-primary {
    background: var(--primary-gradient);
    color: white;
    box-shadow: 0 4px 15px rgba(57, 169, 0, 0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(57, 169, 0, 0.4);
}

.btn-ripple {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.3s, height 0.3s;
}

.btn-primary:active .btn-ripple {
    width: 300px;
    height: 300px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
    }
    
    .header-title {
        font-size: 2rem;
    }
    
    .form-body {
        padding: 2rem 1.5rem;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        justify-content: center;
    }
    
    .toggle-section {
        flex-direction: column;
        gap: 1rem;
    }
    
    .progress-indicator {
        display: none;
    }
}

/* Loading Animation */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.loading {
    animation: pulse 1.5s ease-in-out infinite;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for textarea
    const textarea = document.getElementById('descripcion');
    const charCount = document.getElementById('charCount');
    const maxLength = 500;
    
    function updateCharCount() {
        const currentLength = textarea.value.length;
        charCount.textContent = currentLength;
        
        if (currentLength > maxLength * 0.9) {
            charCount.style.color = '#e53e3e';
        } else if (currentLength > maxLength * 0.7) {
            charCount.style.color = '#ff8c00';
        } else {
            charCount.style.color = '#718096';
        }
    }
    
    textarea.addEventListener('input', updateCharCount);
    updateCharCount();
    
    // Auto-resize textarea
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 200) + 'px';
    });
    
    // Form validation with better UX
    const form = document.getElementById('semilleroForm');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function(e) {
        // Add loading state
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
        
        const nombre = document.getElementById('nombre').value.trim();
        const descripcion = document.getElementById('descripcion').value.trim();
        const director = document.getElementById('director_id').value;
        
        if (!nombre || !descripcion || !director) {
            e.preventDefault();
            
            // Remove loading state
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            
            // Show elegant error message
            showNotification('Por favor, complete todos los campos requeridos.', 'error');
            return false;
        }
        
        if (descripcion.length > maxLength) {
            e.preventDefault();
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            showNotification(`La descripción no puede exceder ${maxLength} caracteres.`, 'error');
            return false;
        }
    });
    
    // Elegant notification system
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
            <span>${message}</span>
        `;
        
        // Add notification styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'error' ? '#fee' : '#e6fffa'};
            color: ${type === 'error' ? '#c53030' : '#234e52'};
            padding: 1rem 1.5rem;
            border-radius: 12px;
            border-left: 4px solid ${type === 'error' ? '#e53e3e' : '#38b2ac'};
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        // Remove after 5 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 5000);
    }
    
    // Input animations
    const inputs = document.querySelectorAll('.form-input, .form-textarea, .form-select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
});
</script>
@endsection