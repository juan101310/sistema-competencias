<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Semilleros - SENA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sena-green-primary: #2E7D32;
            --sena-green-light: #4CAF50;
            --sena-green-dark: #1B5E20;
            --sena-white: #FFFFFF;
            --sena-gray-light: #F8F9FA;
            --sena-gray-medium: #E9ECEF;
            --sena-shadow: rgba(46, 125, 50, 0.15);
            --sena-gradient: linear-gradient(135deg, #2E7D32 0%, #4CAF50 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            line-height: 1.6;
            color: #333;
        }

        /* Navbar Styling */
        .navbar-sena {
            background: var(--sena-gradient);
            box-shadow: 0 4px 20px var(--sena-shadow);
            padding: 1rem 0;
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--sena-white) !important;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .navbar-brand i {
            color: #81C784;
            margin-right: 0.5rem;
            font-size: 1.8rem;
        }

        .nav-link {
            color: var(--sena-white) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem !important;
            border-radius: 25px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            background: var(--sena-gradient);
            position: relative;
            overflow: hidden;
            padding: 120px 0;
            color: var(--sena-white);
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grain)"/></svg>') repeat;
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 8px rgba(0,0,0,0.2);
            animation: fadeInUp 1s ease-out;
        }

        .hero .lead {
            font-size: 1.3rem;
            font-weight: 400;
            margin-bottom: 2rem;
            opacity: 0.95;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .btn-sena {
            background: var(--sena-white);
            color: var(--sena-green-primary);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .btn-sena:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.2);
            color: var(--sena-green-dark);
        }

        /* Features Section */
        .features-section {
            padding: 100px 0;
            background: var(--sena-white);
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
            color: var(--sena-green-dark);
            font-weight: 700;
            font-size: 2.5rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--sena-gradient);
            border-radius: 2px;
        }

        .feature-card {
            background: var(--sena-white);
            border: none;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            height: 100%;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(46, 125, 50, 0.08);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--sena-gradient);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(46, 125, 50, 0.15);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--sena-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--sena-white);
            box-shadow: 0 8px 25px var(--sena-shadow);
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .feature-card h5 {
            color: var(--sena-green-dark);
            font-weight: 600;
            font-size: 1.3rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .feature-card p {
            color: #666;
            text-align: center;
            line-height: 1.7;
        }

        /* Footer */
        .footer-sena {
            background: var(--sena-green-dark);
            color: var(--sena-white);
            padding: 3rem 0 2rem;
            position: relative;
        }

        .footer-sena::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--sena-gradient);
        }

        .footer-brand {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .footer-brand i {
            color: #81C784;
            margin-right: 0.5rem;
        }

        /* Animations */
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero .lead {
                font-size: 1.1rem;
            }
            
            .feature-card {
                margin-bottom: 2rem;
            }
        }

        /* Scroll animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-sena fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-seedling"></i>
                Sistema de Semilleros SENA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>
                    <i class="fas fa-seedling me-3"></i>
                    Sistema de Gestión de Semilleros
                </h1>
                <p class="lead">
                    Plataforma integral del SENA para la gestión de semilleros de investigación,<br>
                    proyectos innovadores y eventos académicos de excelencia.
                </p>
                <a href="{{ route('login') }}" class="btn btn-sena btn-lg">
                    <i class="fas fa-rocket me-2"></i>Comenzar Ahora
                </a>
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <h2 class="section-title fade-in">Características Principales</h2>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h5>Gestión de Semilleros</h5>
                        <p>Administra eficientemente los semilleros de investigación del SENA, sus integrantes y actividades académicas con herramientas avanzadas.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <h5>Seguimiento de Proyectos</h5>
                        <p>Controla las fases de los proyectos, asigna tareas y monitorea el progreso en tiempo real con dashboards interactivos.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h5>Calendario de Eventos</h5>
                        <p>Organiza y difunde eventos académicos, reuniones y actividades de los semilleros con sistema de notificaciones.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h5>Gestión de Integrantes</h5>
                        <p>Administra los miembros de cada semillero, sus roles, competencias y participación en proyectos de investigación.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5>Reportes y Estadísticas</h5>
                        <p>Genera informes detallados sobre el desempeño de semilleros, proyectos y métricas de productividad académica.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5>Control de Acceso</h5>
                        <p>Sistema avanzado de roles y permisos para garantizar la seguridad y confidencialidad de la información institucional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-sena">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="footer-brand">
                        <i class="fas fa-seedling"></i>
                        Sistema de Semilleros SENA
                    </div>
                    <p class="mb-0">Plataforma integral para la gestión de semilleros de investigación del Servicio Nacional de Aprendizaje.</p>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <p class="mb-1">&copy; {{ date('Y') }} SENA - Servicio Nacional de Aprendizaje</p>
                    <p class="mb-0">Todos los derechos reservados</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>