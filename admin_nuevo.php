<?php
require_once 'backend/config.php';
iniciarSesionSegura();

// Verificar que el usuario esté logueado y sea administrador
if (!isset($_SESSION['usuario_id']) || !esAdministrador($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - IMAF</title>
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
            <h3>Panel Admin</h3>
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
                <a href="#cursos" data-section="cursos">
                    <i class="bi bi-journal-bookmark"></i>
                    <span class="nav-link-text">Cursos</span>
                </a>
            </li>
            <li>
                <a href="#usuarios" data-section="usuarios">
                    <i class="bi bi-people-fill"></i>
                    <span class="nav-link-text">Usuarios</span>
                </a>
            </li>
            <li>
                <a href="#inscripciones" data-section="inscripciones">
                    <i class="bi bi-clipboard-check"></i>
                    <span class="nav-link-text">Inscripciones</span>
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
                        <img src="https://via.placeholder.com/40" alt="Admin" width="32" height="32" class="rounded-circle me-2">
                        <span id="nombre-admin">Administrador</span>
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
                                        <h6 class="text-muted">Total Usuarios</h6>
                                        <h4 id="total-usuarios">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-people-fill text-primary" style="font-size: 2rem;"></i>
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
                                        <h6 class="text-muted">Cursos Disponibles</h6>
                                        <h4 id="cursos-disponibles">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-journal-bookmark text-success" style="font-size: 2rem;"></i>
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
                                        <h6 class="text-muted">Inscripciones Pendientes</h6>
                                        <h4 id="inscripciones-pendientes">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-clipboard-check text-warning" style="font-size: 2rem;"></i>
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
                                        <h6 class="text-muted">Total Docentes</h6>
                                        <h4 id="total-docentes">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-person-workspace text-info" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body text-center p-5">
                        <img src="https://via.placeholder.com/1000x400/e9ecef/6c757d?text=Bienvenido+Administrador" alt="Bienvenido" class="img-fluid rounded">
                        <h2 class="mt-4">Bienvenido al Panel de Administración</h2>
                        <p class="lead">Gestiona todos los aspectos del sistema de cursos</p>
                    </div>
                </div>
            </section>

            <!-- Cursos Section -->
            <section id="cursos-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Gestión de Cursos</h6>
                        <div>
                            <button class="btn btn-sm btn-primary me-2" data-bs-toggle="modal" data-bs-target="#crearCursoModal">
                                <i class="bi bi-plus-circle"></i> Crear Curso
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="cursosTable">
                                <thead>
                                    <tr>
                                        <th>Curso</th>
                                        <th>Profesor</th>
                                        <th>Fecha Inicio</th>
                                        <th>Fecha Fin</th>
                                        <th>Días</th>
                                        <th>Hora</th>
                                        <th>Cupo</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="cursos-tbody">
                                    <!-- Los cursos se cargarán dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Usuarios Section -->
            <section id="usuarios-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Gestión de Usuarios</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="usuariosTable">
                                <thead>
                                    <tr>
                                        <th>Cédula</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>Correo</th>
                                        <th>Teléfono</th>
                                        <th>Municipio</th>
                                        <th>Rol</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="usuarios-tbody">
                                    <!-- Los usuarios se cargarán dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Inscripciones Section -->
            <section id="inscripciones-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Inscripciones Pendientes</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="inscripcionesTable">
                                <thead>
                                    <tr>
                                        <th>Estudiante</th>
                                        <th>Curso</th>
                                        <th>Fecha Inscripción</th>
                                        <th>Comprobante</th>
                                        <th>Referencia</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="inscripciones-tbody">
                                    <!-- Las inscripciones se cargarán dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Certificados Section -->
            <section id="certificados-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Gestión de Certificados</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="certificadosTable">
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
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary" onclick="editarPerfil()">Editar Perfil</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Modal Crear Curso -->
    <div class="modal fade" id="crearCursoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="crearCursoForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="curso-base" class="form-label">Curso Base</label>
                                <select class="form-control" id="curso-base" required>
                                    <option value="">Seleccionar curso base</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="profesor-curso" class="form-label">Profesor</label>
                                <select class="form-control" id="profesor-curso" required>
                                    <option value="">Seleccionar profesor</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="fecha-inicio-curso" class="form-label">Fecha de Inicio</label>
                                <input type="date" class="form-control" id="fecha-inicio-curso" required>
                            </div>
                            <div class="col-md-6">
                                <label for="fecha-fin-curso" class="form-label">Fecha de Fin</label>
                                <input type="date" class="form-control" id="fecha-fin-curso" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="dias-clase" class="form-label">Días de Clase</label>
                                <input type="text" class="form-control" id="dias-clase" placeholder="Ej: Lunes, Miércoles, Viernes" required>
                            </div>
                            <div class="col-md-6">
                                <label for="hora-clase" class="form-label">Hora de Clase</label>
                                <input type="time" class="form-control" id="hora-clase" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="precio-curso" class="form-label">Precio</label>
                                <input type="number" class="form-control" id="precio-curso" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <label for="cupo-maximo" class="form-label">Cupo Máximo</label>
                                <input type="number" class="form-control" id="cupo-maximo" value="20" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion-curso" class="form-label">Descripción Adicional</label>
                            <textarea class="form-control" id="descripcion-curso" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="crearCurso()">Crear Curso</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variables globales
        let admin = {};
        let cursos = [];
        let usuarios = [];
        let inscripciones = [];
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

        // Cargar datos del administrador
        async function cargarDatosAdmin() {
            try {
                const result = await apiRequest('obtener_perfil');
                if (result.success) {
                    admin = result.usuario;
                    document.getElementById('nombre-admin').textContent = `${admin.nombre} ${admin.apellido}`;
                    
                    // Cargar datos específicos
                    await cargarEstadisticas();
                    await cargarCursos();
                    await cargarUsuarios();
                    await cargarInscripciones();
                    await cargarCertificados();
                }
            } catch (error) {
                console.error('Error al cargar datos del admin:', error);
            }
        }

        // Cargar estadísticas
        async function cargarEstadisticas() {
            try {
                const result = await apiRequest('obtener_estadisticas');
                if (result.success) {
                    const stats = result.estadisticas;
                    document.getElementById('total-usuarios').textContent = stats.total_usuarios || 0;
                    document.getElementById('cursos-disponibles').textContent = stats.cursos_disponibles || 0;
                    document.getElementById('inscripciones-pendientes').textContent = stats.inscripciones_pendientes || 0;
                    document.getElementById('total-docentes').textContent = stats.total_docentes || 0;
                }
            } catch (error) {
                console.error('Error al cargar estadísticas:', error);
            }
        }

        // Cargar cursos
        async function cargarCursos() {
            try {
                const result = await apiRequest('obtener_cursos');
                if (result.success) {
                    cursos = result.data;
                    actualizarVistaCursos();
                }
            } catch (error) {
                console.error('Error al cargar cursos:', error);
            }
        }

        // Actualizar vista de cursos
        function actualizarVistaCursos() {
            const tbody = document.getElementById('cursos-tbody');
            tbody.innerHTML = '';

            cursos.forEach(curso => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${curso.nombre_curso}</td>
                    <td>${curso.nombre_profesor} ${curso.apellido_profesor}</td>
                    <td>${new Date(curso.fecha_inicio).toLocaleDateString()}</td>
                    <td>${new Date(curso.fecha_fin).toLocaleDateString()}</td>
                    <td>${curso.dias_clase}</td>
                    <td>${curso.hora_clase}</td>
                    <td>${curso.participantes_inscritos}/${curso.cupo_maximo}</td>
                    <td><span class="badge ${curso.estado === 'disponible' ? 'bg-success' : curso.estado === 'en_curso' ? 'bg-info' : 'bg-secondary'}">${curso.estado.replace('_', ' ').toUpperCase()}</span></td>
                    <td>
                        <button class="btn btn-sm btn-info" onclick="verDetalleCurso(${curso.id})">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" onclick="editarCurso(${curso.id})">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="eliminarCurso(${curso.id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Cargar usuarios
        async function cargarUsuarios() {
            try {
                const result = await apiRequest('obtener_usuarios');
                if (result.success) {
                    usuarios = result.data;
                    actualizarVistaUsuarios();
                }
            } catch (error) {
                console.error('Error al cargar usuarios:', error);
            }
        }

        // Actualizar vista de usuarios
        function actualizarVistaUsuarios() {
            const tbody = document.getElementById('usuarios-tbody');
            tbody.innerHTML = '';

            usuarios.forEach(usuario => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${usuario.cedula}</td>
                    <td>${usuario.nombre}</td>
                    <td>${usuario.apellido}</td>
                    <td>${usuario.correo}</td>
                    <td>${usuario.telefono || '-'}</td>
                    <td>${usuario.municipio}</td>
                    <td><span class="badge ${usuario.rol === 'administrador' ? 'bg-danger' : usuario.rol === 'docente' ? 'bg-warning' : 'bg-info'}">${usuario.rol.toUpperCase()}</span></td>
                    <td><span class="badge ${usuario.estado === 'activo' ? 'bg-success' : 'bg-secondary'}">${usuario.estado.toUpperCase()}</span></td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="editarRolUsuario(${usuario.id})">
                            <i class="bi bi-person-gear"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Cargar inscripciones
        async function cargarInscripciones() {
            try {
                const result = await apiRequest('obtener_inscripciones');
                if (result.success) {
                    inscripciones = result.data;
                    actualizarVistaInscripciones();
                }
            } catch (error) {
                console.error('Error al cargar inscripciones:', error);
            }
        }

        // Actualizar vista de inscripciones
        function actualizarVistaInscripciones() {
            const tbody = document.getElementById('inscripciones-tbody');
            tbody.innerHTML = '';

            inscripciones.forEach(inscripcion => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${inscripcion.nombre_estudiante} ${inscripcion.apellido_estudiante}</td>
                    <td>${inscripcion.nombre_curso}</td>
                    <td>${new Date(inscripcion.fecha_inscripcion).toLocaleDateString()}</td>
                    <td><a href="${inscripcion.comprobante_pago}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-image"></i></a></td>
                    <td>${inscripcion.numero_referencia}</td>
                    <td><span class="badge ${inscripcion.estado === 'pendiente' ? 'bg-warning' : inscripcion.estado === 'aprobado' ? 'bg-success' : 'bg-danger'}">${inscripcion.estado.toUpperCase()}</span></td>
                    <td>
                        ${inscripcion.estado === 'pendiente' ? `
                            <button class="btn btn-sm btn-success" onclick="aprobarInscripcion(${inscripcion.id})">
                                <i class="bi bi-check"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="rechazarInscripcion(${inscripcion.id})">
                                <i class="bi bi-x"></i>
                            </button>
                        ` : ''}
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
                            <i class="bi bi-download"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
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
                case 'cursos':
                    cargarCursos();
                    break;
                case 'usuarios':
                    cargarUsuarios();
                    break;
                case 'inscripciones':
                    cargarInscripciones();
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
            document.getElementById('perfil-nombre').value = admin.nombre;
            document.getElementById('perfil-apellido').value = admin.apellido;
            document.getElementById('perfil-cedula').value = admin.cedula;
            document.getElementById('perfil-correo').value = admin.correo;
            document.getElementById('perfil-telefono').value = admin.telefono || '';
            document.getElementById('perfil-municipio').value = admin.municipio;
            document.getElementById('perfil-direccion').value = admin.direccion || '';
        }

        // Funciones de acción
        function crearCurso() {
            const formData = {
                curso_base_id: document.getElementById('curso-base').value,
                profesor_id: document.getElementById('profesor-curso').value,
                fecha_inicio: document.getElementById('fecha-inicio-curso').value,
                fecha_fin: document.getElementById('fecha-fin-curso').value,
                dias_clase: document.getElementById('dias-clase').value,
                hora_clase: document.getElementById('hora-clase').value,
                precio: document.getElementById('precio-curso').value,
                cupo_maximo: document.getElementById('cupo-maximo').value,
                descripcion_adicional: document.getElementById('descripcion-curso').value
            };

            apiRequest('crear_curso', 'POST', formData)
                .then(result => {
                    if (result.success) {
                        alert('Curso creado exitosamente');
                        bootstrap.Modal.getInstance(document.getElementById('crearCursoModal')).hide();
                        cargarCursos();
                    } else {
                        alert('Error: ' + result.message);
                    }
                });
        }

        function aprobarInscripcion(id) {
            if (confirm('¿Estás seguro de aprobar esta inscripción?')) {
                apiRequest('aprobar_inscripcion', 'POST', { inscripcion_id: id })
                    .then(result => {
                        if (result.success) {
                            alert('Inscripción aprobada exitosamente');
                            cargarInscripciones();
                        } else {
                            alert('Error: ' + result.message);
                        }
                    });
            }
        }

        function rechazarInscripcion(id) {
            if (confirm('¿Estás seguro de rechazar esta inscripción?')) {
                apiRequest('rechazar_inscripcion', 'POST', { inscripcion_id: id })
                    .then(result => {
                        if (result.success) {
                            alert('Inscripción rechazada');
                            cargarInscripciones();
                        } else {
                            alert('Error: ' + result.message);
                        }
                    });
            }
        }

        function editarPerfil() {
            const inputs = document.querySelectorAll('#perfil-form input, #perfil-form select, #perfil-form textarea');
            inputs.forEach(input => {
                if (input.id !== 'perfil-cedula') {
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
            cargarDatosAdmin();
            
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
                        case 'cursos':
                            cargarCursos();
                            break;
                        case 'usuarios':
                            cargarUsuarios();
                            break;
                        case 'inscripciones':
                            cargarInscripciones();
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
        });
    </script>
</body>
</html>
