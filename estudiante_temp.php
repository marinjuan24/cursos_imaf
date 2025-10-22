<?php
require_once 'backend/config.php';
iniciarSesionSegura();

// Verificar que el usuario esté logueado y sea estudiante
if (!isset($_SESSION['usuario_id']) || !esEstudiante($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Estudiante - IMAF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-width-collapsed: 70px;
            --header-height: 60px;
            --primary-color: #3c4b64;
            --secondary-color: #ebedef;
            --accent-color: #321fdb;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fb;
            overflow-x: hidden;
        }
        
        #sidebar {
            position: fixed;
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--primary-color);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
        }
        
        #sidebar.collapsed {
            width: var(--sidebar-width-collapsed);
        }
        
        #sidebar.collapsed .sidebar-header h3,
        #sidebar.collapsed .nav-link-text {
            display: none;
        }
        
        #sidebar.collapsed .nav-link i {
            margin-right: 0;
            font-size: 1.5rem;
        }
        
        #sidebar .sidebar-header {
            padding: 20px;
            background-color: #303c54;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        #sidebar ul li a {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            color: #cfd2da;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        #sidebar ul li a:hover {
            background-color: #2c384e;
            color: white;
        }
        
        #sidebar ul li a.active {
            background-color: var(--accent-color);
            color: white;
        }
        
        #sidebar ul li a i {
            margin-right: 10px;
            transition: margin-right 0.3s;
        }
        
        #content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            transition: all 0.3s;
        }
        
        #content.collapsed {
            margin-left: var(--sidebar-width-collapsed);
            width: calc(100% - var(--sidebar-width-collapsed));
        }
        
        .header {
            height: var(--header-height);
            background-color: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 0 20px;
        }
        
        .main-content {
            padding: 20px;
        }
        
        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .stats-card {
            border-left: 4px solid;
        }
        
        .stats-card.primary {
            border-left-color: var(--accent-color);
        }
        
        .stats-card.success {
            border-left-color: #2eb85c;
        }
        
        .stats-card.warning {
            border-left-color: #f9b115;
        }
        
        .stats-card.info {
            border-left-color: #39f;
        }
        
        .course-card {
            transition: transform 0.3s;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
        }
        
        .course-img {
            height: 180px;
            object-fit: cover;
        }
        
        .progress {
            height: 8px;
        }
        
        .certificate-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            color: #333;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .hamburger-button {
            display: none;
        }
        
        @media (max-width: 768px) {
            .hamburger-button {
                display: block;
            }
            
            #sidebar {
                margin-left: -var(--sidebar-width);
                width: var(--sidebar-width);
            }
            
            #sidebar.active {
                margin-left: 0;
            }
            
            #content {
                width: 100%;
                margin-left: 0;
            }
            
            #content.active {
                margin-left: var(--sidebar-width);
                width: calc(100% - var(--sidebar-width));
            }
            
            #sidebar.collapsed {
                margin-left: -var(--sidebar-width-collapsed);
            }
            
            #sidebar.collapsed.active {
                margin-left: 0;
            }
            
            #content.collapsed {
                margin-left: var(--sidebar-width-collapsed);
                width: calc(100% - var(--sidebar-width-collapsed));
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h3>Panel Estudiante</h3>
            <button type="button" id="sidebar-collapse" class="btn btn-sm btn-transparent text-white">
                <i class="bi bi-arrow-left-circle"></i>
            </button>
        </div>
        
        <ul class="list-unstyled">
            <li>
                <a href="#inicio" class="active" data-section="inicio">
                    <i class="bi bi-house-door"></i>
                    <span class="nav-link-text">Inicio</span>
                </a>
            </li>
            <li>
                <a href="#mis-cursos" data-section="mis-cursos">
                    <i class="bi bi-journal-bookmark"></i>
                    <span class="nav-link-text">Mis Cursos</span>
                </a>
            </li>
            <li>
                <a href="#cursos-disponibles" data-section="cursos-disponibles">
                    <i class="bi bi-book"></i>
                    <span class="nav-link-text">Cursos Disponibles</span>
                </a>
            </li>
            <li>
                <a href="#certificados" data-section="certificados">
                    <i class="bi bi-award"></i>
                    <span class="nav-link-text">Mis Certificados</span>
                </a>
            </li>
            <li>
                <a href="#notificaciones" data-section="notificaciones">
                    <i class="bi bi-bell"></i>
                    <span class="nav-link-text">Notificaciones</span>
                    <span class="badge bg-danger float-end nav-link-text" id="notificaciones-count">0</span>
                </a>
            </li>
            <li>
                <a href="#perfil" data-section="perfil">
                    <i class="bi bi-person-circle"></i>
                    <span class="nav-link-text">Mi Perfil</span>
                </a>
            </li>
            <li>
                <a href="#" onclick="cerrarSesion()">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="nav-link-text">Cerrar Sesión</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Content -->
    <div id="content">
        <!-- Header -->
        <header class="header d-flex justify-content-between align-items-center">
            <div>
                <button id="sidebar-toggle" type="button" class="btn btn-sm btn-primary hamburger-button">
                    <i class="bi bi-list"></i>
                </button>
                <button id="sidebar-collapse-btn" type="button" class="btn btn-sm btn-primary d-none d-md-inline-block">
                    <i class="bi bi-arrow-left-circle"></i>
                </button>
            </div>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://via.placeholder.com/40" alt="Estudiante" width="32" height="32" class="rounded-circle me-2">
                        <span id="nombre-estudiante">Estudiante</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
                        <li><a class="dropdown-item" href="#perfil" onclick="mostrarSeccion('perfil')">Mi Perfil</a></li>
                        <li><a class="dropdown-item" href="#" onclick="cerrarSesion()">Cerrar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Inicio Section -->
            <section id="inicio-section" class="content-section">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stats-card primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Cursos Inscritos</h6>
                                        <h4 id="cursos-inscritos">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-journal-bookmark text-primary" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Cursos Completados</h6>
                                        <h4 id="cursos-completados">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">En Progreso</h6>
                                        <h4 id="cursos-progreso">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-clock text-warning" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card info">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Certificados</h6>
                                        <h4 id="total-certificados">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-award text-info" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body text-center p-5">
                        <img src="https://via.placeholder.com/1000x400/e9ecef/6c757d?text=Bienvenido+Estudiante" alt="Bienvenido" class="img-fluid rounded">
                        <h2 class="mt-4">¡Bienvenido a tu Panel de Estudiante!</h2>
                        <p class="lead">Continúa aprendiendo y desarrollando tus habilidades</p>
                    </div>
                </div>
            </section>

            <!-- Mis Cursos Section -->
            <section id="mis-cursos-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Mis Cursos</h6>
                    </div>
                    <div class="card-body">
                        <div class="row" id="mis-cursos-container">
                            <!-- Los cursos se cargarán dinámicamente -->
                        </div>
                    </div>
                </div>
            </section>

            <!-- Cursos Disponibles Section -->
            <section id="cursos-disponibles-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Cursos Disponibles</h6>
                        <select class="form-select" id="categoria-filtro" style="width: 200px;">
                            <option value="">Todas las categorías</option>
                            <option value="manualidades">Manualidades</option>
                            <option value="belleza">Belleza</option>
                            <option value="salud">Salud</option>
                            <option value="tecnologia">Tecnología</option>
                            <option value="gastronomia">Gastronomía</option>
                            <option value="arte">Arte</option>
                            <option value="deportes">Deportes</option>
                            <option value="idiomas">Idiomas</option>
                            <option value="otros">Otros</option>
                        </select>
                    </div>
                    <div class="card-body">
                        <div class="row" id="cursos-disponibles-container">
                            <!-- Los cursos se cargarán dinámicamente -->
                        </div>
                    </div>
                </div>
            </section>

            <!-- Certificados Section -->
            <section id="certificados-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Mis Certificados</h6>
                    </div>
                    <div class="card-body">
                        <div class="row" id="certificados-container">
                            <!-- Los certificados se cargarán dinámicamente -->
                        </div>
                    </div>
                </div>
            </section>

            <!-- Notificaciones Section -->
            <section id="notificaciones-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Notificaciones</h6>
                        <button class="btn btn-sm btn-outline-primary" onclick="marcarTodasLeidas()">
                            <i class="bi bi-check-all"></i> Marcar todas como leídas
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="notificaciones-container">
                            <!-- Las notificaciones se cargarán dinámicamente -->
                        </div>
                    </div>
                </div>
            </section>

            <!-- Perfil Section -->
            <section id="perfil-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Mi Perfil</h6>
                    </div>
                    <div class="card-body">
                        <form id="perfil-form">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="perfil-nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="perfil-nombre" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="perfil-apellido" class="form-label">Apellido</label>
                                    <input type="text" class="form-control" id="perfil-apellido" readonly>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="perfil-cedula" class="form-label">Cédula</label>
                                    <input type="text" class="form-control" id="perfil-cedula" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="perfil-correo" class="form-label">Correo</label>
                                    <input type="email" class="form-control" id="perfil-correo">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="perfil-telefono" class="form-label">Teléfono</label>
                                    <input type="tel" class="form-control" id="perfil-telefono">
                                </div>
                                <div class="col-md-6">
                                    <label for="perfil-fecha-registro" class="form-label">Fecha de Registro</label>
                                    <input type="text" class="form-control" id="perfil-fecha-registro" readonly>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="perfil-municipio" class="form-label">Municipio</label>
                                    <select class="form-control" id="perfil-municipio">
                                        <option value="San Felipe">San Felipe</option>
                                        <option value="Independencia">Independencia</option>
                                        <option value="Cocorote">Cocorote</option>
                                        <option value="Sucre">Sucre</option>
                                        <option value="La Trinidad">La Trinidad</option>
                                        <option value="Urachiche">Urachiche</option>
                                        <option value="Nirgua">Nirgua</option>
                                        <option value="Arístides Bastidas">Arístides Bastidas</option>
                                        <option value="Bolívar">Bolívar</option>
                                        <option value="Bruzual">Bruzual</option>
                                        <option value="Manuel Monge">Manuel Monge</option>
                                        <option value="José Antonio Páez">José Antonio Páez</option>
                                        <option value="Peña">Peña</option>
                                        <option value="Veroes">Veroes</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="perfil-direccion" class="form-label">Dirección</label>
                                    <input type="text" class="form-control" id="perfil-direccion">
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary" onclick="editarPerfil()">Editar Perfil</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Modal Inscribirse -->
    <div class="modal fade" id="inscribirseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Inscribirse en Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="inscribirseForm">
                        <input type="hidden" id="curso-id">
                        <div class="mb-3">
                            <label for="comprobante-pago" class="form-label">Comprobante de Pago</label>
                            <input type="file" class="form-control" id="comprobante-pago" accept="image/*,.pdf" required>
                            <div class="form-text">Sube una imagen o PDF del comprobante de pago</div>
                        </div>
                        <div class="mb-3">
                            <label for="numero-referencia" class="form-label">Número de Referencia</label>
                            <input type="text" class="form-control" id="numero-referencia" placeholder="Ej: REF123456" required>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Una vez enviada tu solicitud, el administrador la revisará y te notificará la decisión.
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="enviarInscripcion()">Enviar Solicitud</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variables globales
        let estudiante = {};
        let misCursos = [];
        let cursosDisponibles = [];
        let certificados = [];
        let notificaciones = [];

        // Función para hacer peticiones a la API
        async function apiRequest(endpoint, method = 'GET', data = null) {
            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                }
            };
            
            if (data) {
                options.body = JSON.stringify(data);
            }
            
            try {
                const response = await fetch(`backend/api.php?action=${endpoint}`, options);
                const result = await response.json();
                return result;
            } catch (error) {
                console.error('Error en la petición:', error);
                return { success: false, message: 'Error de conexión' };
            }
        }

        // Cargar datos del estudiante
        async function cargarDatosEstudiante() {
            try {
                const result = await apiRequest('obtener_perfil');
                if (result.success) {
                    estudiante = result.usuario;
                    document.getElementById('nombre-estudiante').textContent = `${estudiante.nombre} ${estudiante.apellido}`;
                    
                    // Cargar datos específicos
                    await cargarMisCursos();
                    await cargarCursosDisponibles();
                    await cargarCertificados();
                    await cargarNotificaciones();
                    await cargarEstadisticas();
                }
            } catch (error) {
                console.error('Error al cargar datos del estudiante:', error);
            }
        }

        // Cargar mis cursos
        async function cargarMisCursos() {
            try {
                const result = await apiRequest('obtener_participantes');
                if (result.success) {
                    misCursos = result.data;
                    actualizarVistaMisCursos();
                }
            } catch (error) {
                console.error('Error al cargar mis cursos:', error);
            }
        }

        // Actualizar vista de mis cursos
        function actualizarVistaMisCursos() {
            const container = document.getElementById('mis-cursos-container');
            container.innerHTML = '';

            misCursos.forEach(curso => {
                const estadoClass = {
                    'pendiente': 'bg-warning text-dark',
                    'aprobado': 'bg-success',
                    'rechazado': 'bg-danger',
                    'en_curso': 'bg-info text-dark',
                    'completado': 'bg-primary',
                    'reprobado': 'bg-secondary'
                };

                const card = document.createElement('div');
                card.className = 'col-md-6 col-lg-4 mb-4';
                card.innerHTML = `
                    <div class="card course-card h-100 position-relative">
                        <img src="${curso.imagen || 'https://via.placeholder.com/300x180'}" class="card-img-top course-img" alt="Curso">
                        <div class="card-body">
                            <h5 class="card-title">${curso.nombre_curso}</h5>
                            <p class="card-text"><strong>Profesor:</strong> ${curso.nombre_profesor || 'Sin asignar'}</p>
                            <p class="card-text"><small class="text-muted"><strong>Inicio:</strong> ${new Date(curso.fecha_inicio).toLocaleDateString()} | <strong>Fin:</strong> ${new Date(curso.fecha_fin).toLocaleDateString()}</small></p>
                            <p class="card-text"><small class="text-muted"><strong>Días:</strong> ${curso.dias_clase} | <strong>Hora:</strong> ${curso.hora_clase}</small></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge ${estadoClass[curso.estado]}">${curso.estado.toUpperCase()}</span>
                                <span class="text-muted">$${curso.precio}</span>
                            </div>
                            ${curso.calificacion_final ? `
                                <div class="mt-2">
                                    <small><strong>Calificación:</strong> ${curso.calificacion_final}/100</small>
                                </div>
                            ` : ''}
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-info" onclick="verDetalleCurso(${curso.id})">
                                    <i class="bi bi-eye"></i> Ver
                                </button>
                                ${curso.estado === 'completado' ? 
                                    '<button class="btn btn-sm btn-success" onclick="descargarCertificado(' + curso.id + ')"><i class="bi bi-download"></i> Certificado</button>' :
                                    '<button class="btn btn-sm btn-primary" onclick="continuarCurso(' + curso.id + ')" ' + (curso.estado === 'pendiente' ? 'disabled' : '') + '><i class="bi bi-play"></i> Continuar</button>'
                                }
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        // Cargar cursos disponibles
        async function cargarCursosDisponibles() {
            try {
                const result = await apiRequest('obtener_cursos');
                if (result.success) {
                    // Filtrar solo cursos disponibles y no inscritos
                    const cursosInscritosIds = misCursos.map(c => c.curso_promocion_id);
                    cursosDisponibles = result.data.filter(curso => 
                        curso.estado === 'disponible' && !cursosInscritosIds.includes(curso.id)
                    );
                    actualizarVistaCursosDisponibles();
                }
            } catch (error) {
                console.error('Error al cargar cursos disponibles:', error);
            }
        }

        // Actualizar vista de cursos disponibles
        function actualizarVistaCursosDisponibles() {
            const container = document.getElementById('cursos-disponibles-container');
            container.innerHTML = '';

            const categoriaFiltro = document.getElementById('categoria-filtro').value;
            let cursosFiltrados = cursosDisponibles;
            
            if (categoriaFiltro) {
                cursosFiltrados = cursosFiltrados.filter(curso => curso.categoria === categoriaFiltro);
            }

            cursosFiltrados.forEach(curso => {
                const card = document.createElement('div');
                card.className = 'col-md-6 col-lg-4 mb-4';
                card.innerHTML = `
                    <div class="card course-card h-100">
                        <img src="${curso.imagen || 'https://via.placeholder.com/300x180'}" class="card-img-top course-img" alt="Curso">
                        <div class="card-body">
                            <h5 class="card-title">${curso.nombre_curso}</h5>
                            <p class="card-text"><strong>Profesor:</strong> ${curso.nombre_profesor || 'Sin asignar'}</p>
                            <p class="card-text"><strong>Categoría:</strong> ${curso.categoria}</p>
                            <p class="card-text"><small class="text-muted"><strong>Inicio:</strong> ${new Date(curso.fecha_inicio).toLocaleDateString()} | <strong>Fin:</strong> ${new Date(curso.fecha_fin).toLocaleDateString()}</small></p>
                            <p class="card-text"><small class="text-muted"><strong>Días:</strong> ${curso.dias_clase} | <strong>Hora:</strong> ${curso.hora_clase}</small></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">DISPONIBLE</span>
                                <span class="text-muted">$${curso.precio}</span>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">Cupos disponibles: ${curso.cupo_disponible}</small>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-info" onclick="verDetalleCursoDisponible(${curso.id})">
                                    <i class="bi bi-eye"></i> Ver
                                </button>
                                <button class="btn btn-sm btn-success" onclick="inscribirseCurso(${curso.id})" ${curso.cupo_disponible <= 0 ? 'disabled' : ''}>
                                    <i class="bi bi-plus-circle"></i> Inscribirse
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        // Cargar certificados
        async function cargarCertificados() {
            try {
                const result = await apiRequest('obtener_certificados');
                if (result.success) {
                    certificados = result.data;
                    actualizarVistaCertificados();
                }
            } catch (error) {
                console.error('Error al cargar certificados:', error);
            }
        }

        // Actualizar vista de certificados
        function actualizarVistaCertificados() {
            const container = document.getElementById('certificados-container');
            container.innerHTML = '';

            certificados.forEach(certificado => {
                const card = document.createElement('div');
                card.className = 'col-md-6 col-lg-4 mb-4';
                card.innerHTML = `
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-award text-warning" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">${certificado.nombre_curso}</h5>
                            <p class="card-text"><strong>Código:</strong> ${certificado.codigo_certificado}</p>
                            <p class="card-text"><small class="text-muted">Obtenido: ${new Date(certificado.fecha_emision).toLocaleDateString()}</small></p>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <button class="btn btn-success" onclick="descargarCertificado(${certificado.id})">
                                <i class="bi bi-download"></i> Descargar
                            </button>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        // Cargar notificaciones
        async function cargarNotificaciones() {
            try {
                const result = await apiRequest('obtener_notificaciones');
                if (result.success) {
                    notificaciones = result.data;
                    actualizarVistaNotificaciones();
                }
            } catch (error) {
                console.error('Error al cargar notificaciones:', error);
            }
        }

        // Actualizar vista de notificaciones
        function actualizarVistaNotificaciones() {
            const container = document.getElementById('notificaciones-container');
            container.innerHTML = '';

            notificaciones.forEach(notificacion => {
                const card = document.createElement('div');
                card.className = `card mb-3 ${notificacion.leida ? '' : 'border-primary'}`;
                card.innerHTML = `
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="card-title">${notificacion.titulo}</h6>
                                <p class="card-text">${notificacion.mensaje}</p>
                                <small class="text-muted">${new Date(notificacion.fecha_creacion).toLocaleDateString()}</small>
                            </div>
                            <div class="ms-3">
                                ${!notificacion.leida ? '<span class="badge bg-primary">Nueva</span>' : ''}
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });

            // Actualizar contador
            const noLeidas = notificaciones.filter(n => !n.leida).length;
            document.getElementById('notificaciones-count').textContent = noLeidas;
        }

        // Cargar estadísticas
        async function cargarEstadisticas() {
            try {
                const result = await apiRequest('obtener_estadisticas');
                if (result.success) {
                    const stats = result.estadisticas;
                    document.getElementById('cursos-inscritos').textContent = stats.cursos_inscritos || 0;
                    document.getElementById('cursos-completados').textContent = stats.cursos_completados || 0;
                    document.getElementById('cursos-progreso').textContent = stats.cursos_progreso || 0;
                    document.getElementById('total-certificados').textContent = stats.total_certificados || 0;
                }
            } catch (error) {
                console.error('Error al cargar estadísticas:', error);
            }
        }

        // Navegación entre secciones
        function mostrarSeccion(seccion) {
            // Ocultar todas las secciones
            document.querySelectorAll('.content-section').forEach(section => {
                section.style.display = 'none';
            });

            // Remover clase active de todos los enlaces
            document.querySelectorAll('#sidebar a[data-section]').forEach(link => {
                link.classList.remove('active');
            });

            // Mostrar sección seleccionada
            document.getElementById(`${seccion}-section`).style.display = 'block';

            // Agregar clase active al enlace correspondiente
            document.querySelector(`#sidebar a[data-section="${seccion}"]`).classList.add('active');
        }

        // Funciones de acción
        function verDetalleCurso(id) {
            alert(`Ver detalle del curso ${id}`);
        }

        function verDetalleCursoDisponible(id) {
            alert(`Ver detalle del curso disponible ${id}`);
        }

        function continuarCurso(id) {
            alert(`Continuar curso ${id}`);
        }

        function inscribirseCurso(id) {
            document.getElementById('curso-id').value = id;
            const modal = new bootstrap.Modal(document.getElementById('inscribirseModal'));
            modal.show();
        }

        function enviarInscripcion() {
            const cursoId = document.getElementById('curso-id').value;
            const comprobante = document.getElementById('comprobante-pago').files[0];
            const referencia = document.getElementById('numero-referencia').value;

            if (!comprobante || !referencia) {
                alert('Por favor, completa todos los campos');
                return;
            }

            // Crear FormData para subir archivo
            const formData = new FormData();
            formData.append('curso_promocion_id', cursoId);
            formData.append('comprobante_pago', comprobante);
            formData.append('numero_referencia', referencia);

            fetch('backend/api.php?action=inscribirse_curso', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    alert('Solicitud enviada exitosamente. Espera la aprobación del administrador.');
                    bootstrap.Modal.getInstance(document.getElementById('inscribirseModal')).hide();
                    cargarCursosDisponibles();
                } else {
                    alert('Error: ' + result.message);
                }
            });
        }

        function descargarCertificado(id) {
            window.open(`backend/generar_certificado.php?id=${id}`, '_blank');
        }

        function marcarTodasLeidas() {
            notificaciones.forEach(n => {
                if (!n.leida) {
                    apiRequest('marcar_notificacion_leida', 'POST', { notificacion_id: n.id });
                }
            });
            cargarNotificaciones();
        }

        function cargarPerfil() {
            document.getElementById('perfil-nombre').value = estudiante.nombre;
            document.getElementById('perfil-apellido').value = estudiante.apellido;
            document.getElementById('perfil-cedula').value = estudiante.cedula;
            document.getElementById('perfil-correo').value = estudiante.correo;
            document.getElementById('perfil-telefono').value = estudiante.telefono || '';
            document.getElementById('perfil-municipio').value = estudiante.municipio;
            document.getElementById('perfil-direccion').value = estudiante.direccion || '';
            document.getElementById('perfil-fecha-registro').value = new Date(estudiante.fecha_registro).toLocaleDateString();
        }

        function editarPerfil() {
            const inputs = document.querySelectorAll('#perfil-form input, #perfil-form select');
            inputs.forEach(input => {
                if (input.id !== 'perfil-cedula' && input.id !== 'perfil-fecha-registro') {
                    input.readOnly = !input.readOnly;
                }
            });
        }

        function cerrarSesion() {
            if (confirm('¿Estás seguro de que quieres cerrar sesión?')) {
                apiRequest('logout', 'POST')
                    .then(() => {
                        window.location.href = 'login.php';
                    });
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Cargar datos iniciales
            cargarDatosEstudiante();
            
            // Toggle sidebar on mobile
            document.getElementById('sidebar-toggle').addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('active');
                document.getElementById('content').classList.toggle('active');
            });
            
            // Collapse sidebar on desktop
            document.getElementById('sidebar-collapse').addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('collapsed');
                document.getElementById('content').classList.toggle('collapsed');
                
                const icon = this.querySelector('i');
                if (icon.classList.contains('bi-arrow-left-circle')) {
                    icon.classList.replace('bi-arrow-left-circle', 'bi-arrow-right-circle');
                } else {
                    icon.classList.replace('bi-arrow-right-circle', 'bi-arrow-left-circle');
                }
            });
            
            document.getElementById('sidebar-collapse-btn').addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('collapsed');
                document.getElementById('content').classList.toggle('collapsed');
                
                const icon = document.getElementById('sidebar-collapse').querySelector('i');
                if (icon.classList.contains('bi-arrow-left-circle')) {
                    icon.classList.replace('bi-arrow-left-circle', 'bi-arrow-right-circle');
                } else {
                    icon.classList.replace('bi-arrow-right-circle', 'bi-arrow-left-circle');
                }
            });
            
            // Navigation
            const navLinks = document.querySelectorAll('#sidebar a[data-section]');
            const contentSections = document.querySelectorAll('.content-section');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links and sections
                    navLinks.forEach(l => l.classList.remove('active'));
                    contentSections.forEach(s => s.style.display = 'none');
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Show corresponding section
                    const sectionId = this.getAttribute('data-section') + '-section';
                    document.getElementById(sectionId).style.display = 'block';
                    
                    // Cargar datos específicos de la sección
                    const seccion = this.getAttribute('data-section');
                    switch(seccion) {
                        case 'perfil':
                            cargarPerfil();
                            break;
                    }
                });
            });

            // Filtros
            document.getElementById('categoria-filtro').addEventListener('change', cargarCursosDisponibles);
        });
    </script>
</body>
</html>
