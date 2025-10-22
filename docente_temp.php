<?php
require_once 'backend/config.php';
iniciarSesionSegura();

// Verificar que el usuario esté logueado y sea docente
if (!isset($_SESSION['usuario_id']) || !esDocente($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Docente - IMAF</title>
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
            <h3>Panel Docente</h3>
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
                <a href="#estudiantes" data-section="estudiantes">
                    <i class="bi bi-people-fill"></i>
                    <span class="nav-link-text">Mis Estudiantes</span>
                </a>
            </li>
            <li>
                <a href="#calificaciones" data-section="calificaciones">
                    <i class="bi bi-star-fill"></i>
                    <span class="nav-link-text">Calificaciones</span>
                </a>
            </li>
            <li>
                <a href="#certificados" data-section="certificados">
                    <i class="bi bi-award"></i>
                    <span class="nav-link-text">Certificados</span>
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
                        <img src="https://via.placeholder.com/40" alt="Docente" width="32" height="32" class="rounded-circle me-2">
                        <span id="nombre-docente">Docente</span>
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
                                        <h6 class="text-muted">Cursos Activos</h6>
                                        <h4 id="cursos-activos">0</h4>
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
                                        <h6 class="text-muted">Total Estudiantes</h6>
                                        <h4 id="total-estudiantes">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-people-fill text-success" style="font-size: 2rem;"></i>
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
                                        <h6 class="text-muted">Por Calificar</h6>
                                        <h4 id="por-calificar">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-star text-warning" style="font-size: 2rem;"></i>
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
                                        <h6 class="text-muted">Especialidad</h6>
                                        <h6 id="especialidad-docente">-</h6>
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
                        <img src="https://via.placeholder.com/1000x400/e9ecef/6c757d?text=Bienvenido+Docente" alt="Bienvenido" class="img-fluid rounded">
                        <h2 class="mt-4">Bienvenido al Panel de Docente</h2>
                        <p class="lead">Gestiona tus cursos y estudiantes de forma eficiente</p>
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

            <!-- Estudiantes Section -->
            <section id="estudiantes-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Mis Estudiantes</h6>
                        <select class="form-select" id="curso-filtro" style="width: 200px;">
                            <option value="">Todos los cursos</option>
                        </select>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="estudiantesTable">
                                <thead>
                                    <tr>
                                        <th>Estudiante</th>
                                        <th>Curso</th>
                                        <th>Estado</th>
                                        <th>Fecha Inscripción</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="estudiantes-tbody">
                                    <!-- Los estudiantes se cargarán dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Calificaciones Section -->
            <section id="calificaciones-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Gestión de Calificaciones</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="m-0">Seleccionar Curso</h6>
                                    </div>
                                    <div class="card-body">
                                        <select class="form-select" id="curso-calificaciones">
                                            <option value="">Seleccionar curso...</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="m-0">Filtrar por Estado</h6>
                                    </div>
                                    <div class="card-body">
                                        <select class="form-select" id="estado-calificaciones">
                                            <option value="">Todos</option>
                                            <option value="en_curso">En Curso</option>
                                            <option value="completado">Completados</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="calificaciones-table">
                                    <thead>
                                        <tr>
                                            <th>Estudiante</th>
                                            <th>Curso</th>
                                            <th>Estado</th>
                                            <th>Calificación</th>
                                            <th>Observaciones</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="calificaciones-tbody">
                                        <!-- Las calificaciones se cargarán dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Certificados Section -->
            <section id="certificados-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Certificados Generados</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="certificados-table">
                                <thead>
                                    <tr>
                                        <th>Estudiante</th>
                                        <th>Curso</th>
                                        <th>Código</th>
                                        <th>Fecha Emisión</th>
                                        <th>Descargado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="certificados-tbody">
                                    <!-- Los certificados se cargarán dinámicamente -->
                                </tbody>
                            </table>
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
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="perfil-direccion" class="form-label">Dirección</label>
                                    <textarea class="form-control" id="perfil-direccion" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="perfil-especialidades" class="form-label">Especialidades</label>
                                    <input type="text" class="form-control" id="perfil-especialidades" readonly>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="perfil-experiencia" class="form-label">Experiencia</label>
                                    <textarea class="form-control" id="perfil-experiencia" rows="3" readonly></textarea>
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

    <!-- Modal Calificar Estudiante -->
    <div class="modal fade" id="calificarModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Calificar Estudiante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="calificarForm">
                        <input type="hidden" id="participante-id">
                        <div class="mb-3">
                            <label for="calificacion" class="form-label">Calificación (0-100)</label>
                            <input type="number" class="form-control" id="calificacion" min="0" max="100" required>
                        </div>
                        <div class="mb-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control" id="observaciones" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estado Final</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="estado-final" id="aprobado" value="completado">
                                    <label class="form-check-label" for="aprobado">Aprobado</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="estado-final" id="reprobado" value="reprobado">
                                    <label class="form-check-label" for="reprobado">Reprobado</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarCalificacion()">Guardar Calificación</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variables globales
        let docente = {};
        let misCursos = [];
        let misEstudiantes = [];
        let certificados = [];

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

        // Cargar datos del docente
        async function cargarDatosDocente() {
            try {
                const result = await apiRequest('obtener_perfil');
                if (result.success) {
                    docente = result.usuario;
                    document.getElementById('nombre-docente').textContent = `${docente.nombre} ${docente.apellido}`;
                    
                    if (result.info_adicional.especialidades) {
                        document.getElementById('especialidad-docente').textContent = result.info_adicional.especialidades.join(', ');
                    }
                    
                    // Cargar datos específicos
                    await cargarMisCursos();
                    await cargarEstadisticas();
                }
            } catch (error) {
                console.error('Error al cargar datos del docente:', error);
            }
        }

        // Cargar mis cursos
        async function cargarMisCursos() {
            try {
                const result = await apiRequest('obtener_cursos');
                if (result.success) {
                    // Filtrar solo los cursos de este docente
                    misCursos = result.data.filter(curso => curso.profesor_id == docente.id);
                    actualizarVistaMisCursos();
                    actualizarFiltrosCursos();
                }
            } catch (error) {
                console.error('Error al cargar cursos:', error);
            }
        }

        // Actualizar vista de mis cursos
        function actualizarVistaMisCursos() {
            const container = document.getElementById('mis-cursos-container');
            container.innerHTML = '';

            misCursos.forEach(curso => {
                const estadoClass = {
                    'disponible': 'bg-success',
                    'en_curso': 'bg-info text-dark',
                    'terminado': 'bg-secondary'
                };

                const card = document.createElement('div');
                card.className = 'col-md-6 col-lg-4 mb-4';
                card.innerHTML = `
                    <div class="card course-card h-100">
                        <img src="${curso.imagen || 'https://via.placeholder.com/300x180'}" class="card-img-top course-img" alt="Curso">
                        <div class="card-body">
                            <h5 class="card-title">${curso.nombre_curso}</h5>
                            <p class="card-text"><strong>Categoría:</strong> ${curso.categoria}</p>
                            <p class="card-text"><small class="text-muted"><strong>Inicio:</strong> ${new Date(curso.fecha_inicio).toLocaleDateString()} | <strong>Fin:</strong> ${new Date(curso.fecha_fin).toLocaleDateString()}</small></p>
                            <p class="card-text"><small class="text-muted"><strong>Días:</strong> ${curso.dias_clase} | <strong>Hora:</strong> ${curso.hora_clase}</small></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge ${estadoClass[curso.estado]}">${curso.estado.replace('_', ' ').toUpperCase()}</span>
                                <span class="text-muted">$${curso.precio}</span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-sm btn-info" onclick="verDetalleCurso(${curso.id})">
                                    <i class="bi bi-eye"></i> Ver
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="finalizarCurso(${curso.id})" ${curso.estado === 'terminado' ? 'disabled' : ''}>
                                    <i class="bi bi-check-circle"></i> Finalizar
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        // Actualizar filtros de cursos
        function actualizarFiltrosCursos() {
            const filtroEstudiantes = document.getElementById('curso-filtro');
            const filtroCalificaciones = document.getElementById('curso-calificaciones');
            
            // Limpiar opciones existentes
            filtroEstudiantes.innerHTML = '<option value="">Todos los cursos</option>';
            filtroCalificaciones.innerHTML = '<option value="">Seleccionar curso...</option>';
            
            misCursos.forEach(curso => {
                const option1 = document.createElement('option');
                option1.value = curso.id;
                option1.textContent = curso.nombre_curso;
                filtroEstudiantes.appendChild(option1);
                
                const option2 = document.createElement('option');
                option2.value = curso.id;
                option2.textContent = curso.nombre_curso;
                filtroCalificaciones.appendChild(option2);
            });
        }

        // Cargar estudiantes
        async function cargarEstudiantes() {
            try {
                const result = await apiRequest('obtener_participantes');
                if (result.success) {
                    // Filtrar solo estudiantes de cursos de este docente
                    const cursoIds = misCursos.map(c => c.id);
                    misEstudiantes = result.data.filter(participante => 
                        cursoIds.includes(participante.curso_promocion_id)
                    );
                    actualizarVistaEstudiantes();
                }
            } catch (error) {
                console.error('Error al cargar estudiantes:', error);
            }
        }

        // Actualizar vista de estudiantes
        function actualizarVistaEstudiantes() {
            const tbody = document.getElementById('estudiantes-tbody');
            tbody.innerHTML = '';

            misEstudiantes.forEach(participante => {
                const estadoClass = {
                    'pendiente': 'bg-warning text-dark',
                    'aprobado': 'bg-success',
                    'rechazado': 'bg-danger',
                    'en_curso': 'bg-info text-dark',
                    'completado': 'bg-primary',
                    'reprobado': 'bg-secondary'
                };

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${participante.nombre_estudiante} ${participante.apellido_estudiante}</td>
                    <td>${participante.nombre_curso}</td>
                    <td><span class="badge ${estadoClass[participante.estado]}">${participante.estado.toUpperCase()}</span></td>
                    <td>${new Date(participante.fecha_inscripcion).toLocaleDateString()}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="calificarEstudiante(${participante.id})" ${participante.estado !== 'en_curso' ? 'disabled' : ''}>
                            <i class="bi bi-star"></i> Calificar
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Cargar calificaciones
        async function cargarCalificaciones() {
            try {
                const cursoId = document.getElementById('curso-calificaciones').value;
                const estado = document.getElementById('estado-calificaciones').value;
                
                let participantes = misEstudiantes;
                
                if (cursoId) {
                    participantes = participantes.filter(p => p.curso_promocion_id == cursoId);
                }
                
                if (estado) {
                    participantes = participantes.filter(p => p.estado === estado);
                }
                
                actualizarVistaCalificaciones(participantes);
            } catch (error) {
                console.error('Error al cargar calificaciones:', error);
            }
        }

        // Actualizar vista de calificaciones
        function actualizarVistaCalificaciones(participantes) {
            const tbody = document.getElementById('calificaciones-tbody');
            tbody.innerHTML = '';

            participantes.forEach(participante => {
                const estadoClass = {
                    'pendiente': 'bg-warning text-dark',
                    'aprobado': 'bg-success',
                    'rechazado': 'bg-danger',
                    'en_curso': 'bg-info text-dark',
                    'completado': 'bg-primary',
                    'reprobado': 'bg-secondary'
                };

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${participante.nombre_estudiante} ${participante.apellido_estudiante}</td>
                    <td>${participante.nombre_curso}</td>
                    <td><span class="badge ${estadoClass[participante.estado]}">${participante.estado.toUpperCase()}</span></td>
                    <td>${participante.calificacion_final || '-'}</td>
                    <td>${participante.observaciones || '-'}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="calificarEstudiante(${participante.id})" ${participante.estado !== 'en_curso' ? 'disabled' : ''}>
                            <i class="bi bi-star"></i> Calificar
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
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
            const tbody = document.getElementById('certificados-tbody');
            tbody.innerHTML = '';

            certificados.forEach(certificado => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${certificado.nombre_estudiante} ${certificado.apellido_estudiante}</td>
                    <td>${certificado.nombre_curso}</td>
                    <td>${certificado.codigo_certificado}</td>
                    <td>${new Date(certificado.fecha_emision).toLocaleDateString()}</td>
                    <td><span class="badge ${certificado.descargado ? 'bg-success' : 'bg-warning'}">${certificado.descargado ? 'SÍ' : 'NO'}</span></td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="descargarCertificado(${certificado.id})">
                            <i class="bi bi-download"></i> Descargar
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Cargar estadísticas
        async function cargarEstadisticas() {
            try {
                const result = await apiRequest('obtener_estadisticas');
                if (result.success) {
                    const stats = result.estadisticas;
                    document.getElementById('cursos-activos').textContent = stats.cursos_activos || 0;
                    document.getElementById('total-estudiantes').textContent = stats.total_estudiantes || 0;
                    document.getElementById('por-calificar').textContent = stats.calificaciones_pendientes || 0;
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

            // Cargar datos específicos de la sección
            switch(seccion) {
                case 'estudiantes':
                    cargarEstudiantes();
                    break;
                case 'calificaciones':
                    cargarCalificaciones();
                    break;
                case 'certificados':
                    cargarCertificados();
                    break;
                case 'perfil':
                    cargarPerfil();
                    break;
            }
        }

        // Cargar perfil
        function cargarPerfil() {
            document.getElementById('perfil-nombre').value = docente.nombre;
            document.getElementById('perfil-apellido').value = docente.apellido;
            document.getElementById('perfil-cedula').value = docente.cedula;
            document.getElementById('perfil-correo').value = docente.correo;
            document.getElementById('perfil-telefono').value = docente.telefono || '';
            document.getElementById('perfil-municipio').value = docente.municipio;
            document.getElementById('perfil-direccion').value = docente.direccion || '';
            document.getElementById('perfil-especialidades').value = docente.especialidades || '';
            document.getElementById('perfil-experiencia').value = docente.experiencia || '';
        }

        // Funciones de acción
        function verDetalleCurso(id) {
            alert(`Ver detalle del curso ${id}`);
        }

        function finalizarCurso(id) {
            if (confirm('¿Estás seguro de finalizar este curso?')) {
                apiRequest('finalizar_curso', 'POST', { curso_id: id })
                    .then(result => {
                        if (result.success) {
                            alert('Curso finalizado exitosamente');
                            cargarMisCursos();
                        } else {
                            alert('Error: ' + result.message);
                        }
                    });
            }
        }

        function calificarEstudiante(id) {
            document.getElementById('participante-id').value = id;
            const modal = new bootstrap.Modal(document.getElementById('calificarModal'));
            modal.show();
        }

        function guardarCalificacion() {
            const participanteId = document.getElementById('participante-id').value;
            const calificacion = document.getElementById('calificacion').value;
            const observaciones = document.getElementById('observaciones').value;
            const estadoFinal = document.querySelector('input[name="estado-final"]:checked').value;

            if (!calificacion || !estadoFinal) {
                alert('Por favor, completa todos los campos requeridos');
                return;
            }

            apiRequest('calificar_participante', 'POST', {
                participante_id: participanteId,
                calificacion: calificacion,
                observaciones: observaciones,
                estado: estadoFinal
            })
            .then(result => {
                if (result.success) {
                    alert('Calificación guardada exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('calificarModal')).hide();
                    cargarEstudiantes();
                    cargarCalificaciones();
                } else {
                    alert('Error: ' + result.message);
                }
            });
        }

        function descargarCertificado(id) {
            window.open(`backend/generar_certificado.php?id=${id}`, '_blank');
        }

        function editarPerfil() {
            const inputs = document.querySelectorAll('#perfil-form input, #perfil-form select, #perfil-form textarea');
            inputs.forEach(input => {
                if (input.id !== 'perfil-cedula' && input.id !== 'perfil-especialidades' && input.id !== 'perfil-experiencia') {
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
            cargarDatosDocente();
            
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
                        case 'estudiantes':
                            cargarEstudiantes();
                            break;
                        case 'calificaciones':
                            cargarCalificaciones();
                            break;
                        case 'certificados':
                            cargarCertificados();
                            break;
                        case 'perfil':
                            cargarPerfil();
                            break;
                    }
                });
            });

            // Filtros
            document.getElementById('curso-filtro').addEventListener('change', cargarEstudiantes);
            document.getElementById('curso-calificaciones').addEventListener('change', cargarCalificaciones);
            document.getElementById('estado-calificaciones').addEventListener('change', cargarCalificaciones);
        });
    </script>
</body>
</html>
