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
                    <span class="badge bg-danger float-end nav-link-text" id="inscripciones-count">0</span>
                </a>
            </li>
            <li>
                <a href="#certificados" data-section="certificados">
                    <i class="bi bi-award"></i>
                    <span class="nav-link-text">Certificados</span>
                </a>
            </li>
            <li>
                <a href="#plantillas" data-section="plantillas">
                    <i class="bi bi-file-earmark-text"></i>
                    <span class="nav-link-text">Plantillas</span>
                </a>
            </li>
            <li>
                <a href="#gestionar" data-section="gestionar">
                    <i class="bi bi-gear"></i>
                    <span class="nav-link-text">Gestionar</span>
                </a>
            </li>
            <li>
                <a href="#reportes" data-section="reportes">
                    <i class="bi bi-graph-up"></i>
                    <span class="nav-link-text">Reportes</span>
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
                            <button class="btn btn-sm btn-outline-secondary me-2" onclick="mostrarFiltros('cursos')">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#crearCursoModal">
                                <i class="bi bi-plus-circle"></i> Crear Curso
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" id="courses-container">
                                    <!-- Los cursos se cargarán dinámicamente -->
                                    </div>
                                        </div>
                                    </div>
            </section>

            <!-- Usuarios Section -->
            <section id="usuarios-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Gestión de Usuarios</h6>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary me-2" onclick="mostrarFiltros('usuarios')">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#crearUsuarioModal">
                                <i class="bi bi-plus-circle"></i> Crear Usuario
                            </button>
                        </div>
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

            <!-- Plantillas Section -->
            <section id="plantillas-section" class="content-section" style="display: none;">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Plantillas de Certificados</h6>
                        <button class="btn btn-primary btn-sm" onclick="editarPlantilla()">
                            <i class="bi bi-pencil"></i> Editar Plantilla
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <form id="plantilla-form">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                            <label for="plantilla-titulo" class="form-label">Título del Certificado</label>
                                            <input type="text" class="form-control" id="plantilla-titulo" value="CERTIFICADO DE PARTICIPACIÓN">
                                                </div>
                                                <div class="col-md-6">
                                            <label for="plantilla-subtitulo" class="form-label">Subtítulo</label>
                                            <input type="text" class="form-control" id="plantilla-subtitulo" value="Se certifica que">
                                                </div>
                                            </div>
                                    <div class="mb-3">
                                        <label for="plantilla-contenido" class="form-label">Contenido</label>
                                        <textarea class="form-control" id="plantilla-contenido" rows="3">ha completado exitosamente el curso</textarea>
                                    </div>
                                    <div class="row mb-3">
                                                <div class="col-md-6">
                                            <label for="plantilla-firma-director" class="form-label">Texto Firma Director</label>
                                            <input type="text" class="form-control" id="plantilla-firma-director" value="Director General">
                                                </div>
                                                <div class="col-md-6">
                                            <label for="plantilla-firma-profesor" class="form-label">Texto Firma Profesor</label>
                                            <input type="text" class="form-control" id="plantilla-firma-profesor" value="Profesor del Curso">
                                                </div>
                                            </div>
                                    <div class="row mb-3">
                            <div class="col-md-6">
                                            <label for="plantilla-fecha-emision" class="form-label">Texto Fecha de Emisión</label>
                                            <input type="text" class="form-control" id="plantilla-fecha-emision" value="Fecha de Emisión">
                            </div>
                            <div class="col-md-6">
                                            <label for="plantilla-codigo-certificado" class="form-label">Texto Código de Certificado</label>
                                            <input type="text" class="form-control" id="plantilla-codigo-certificado" value="Código de Certificado">
                                    </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="plantilla-logo-url" class="form-label">URL del Logo</label>
                                        <input type="text" class="form-control" id="plantilla-logo-url" value="assets/logo-imaf.png">
                                </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                            <label for="plantilla-color-principal" class="form-label">Color Principal</label>
                                            <input type="color" class="form-control form-control-color" id="plantilla-color-principal" value="#2c3e50">
                            </div>
                            <div class="col-md-6">
                                            <label for="plantilla-color-secundario" class="form-label">Color Secundario</label>
                                            <input type="color" class="form-control form-control-color" id="plantilla-color-secundario" value="#3498db">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                            <label for="plantilla-fuente-titulo" class="form-label">Fuente del Título</label>
                                            <select class="form-control" id="plantilla-fuente-titulo">
                                                <option value="Arial">Arial</option>
                                                <option value="Times New Roman">Times New Roman</option>
                                                <option value="Georgia">Georgia</option>
                                                <option value="Verdana">Verdana</option>
                                                <option value="Helvetica">Helvetica</option>
                                            </select>
                            </div>
                            <div class="col-md-6">
                                            <label for="plantilla-fuente-contenido" class="form-label">Fuente del Contenido</label>
                                            <select class="form-control" id="plantilla-fuente-contenido">
                                                <option value="Arial">Arial</option>
                                                <option value="Times New Roman">Times New Roman</option>
                                                <option value="Georgia">Georgia</option>
                                                <option value="Verdana">Verdana</option>
                                                <option value="Helvetica">Helvetica</option>
                                            </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                            <label for="plantilla-tamaño-titulo" class="form-label">Tamaño del Título</label>
                                            <select class="form-control" id="plantilla-tamaño-titulo">
                                                <option value="24px">24px</option>
                                                <option value="28px">28px</option>
                                                <option value="32px" selected>32px</option>
                                                <option value="36px">36px</option>
                                                <option value="40px">40px</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                            <label for="plantilla-tamaño-contenido" class="form-label">Tamaño del Contenido</label>
                                            <select class="form-control" id="plantilla-tamaño-contenido">
                                                <option value="14px">14px</option>
                                                <option value="16px">16px</option>
                                                <option value="18px" selected>18px</option>
                                                <option value="20px">20px</option>
                                                <option value="22px">22px</option>
                                            </select>
                            </div>
                        </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-success me-2" onclick="guardarPlantilla()">
                                            <i class="bi bi-save"></i> Guardar Plantilla
                                        </button>
                                        <button type="button" class="btn btn-info" onclick="previsualizarPlantilla()">
                                            <i class="bi bi-eye"></i> Previsualizar
                                        </button>
                            </div>
                                </form>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="m-0">Vista Previa</h6>
                        </div>
                                    <div class="card-body">
                                        <div id="preview-certificado" style="border: 2px solid #ddd; padding: 20px; background: white; text-align: center; min-height: 300px;">
                                            <div style="font-size: 24px; font-weight: bold; color: #2c3e50; margin-bottom: 20px;">
                                                CERTIFICADO DE PARTICIPACIÓN
                            </div>
                                            <div style="font-size: 18px; color: #3498db; margin-bottom: 30px; font-style: italic;">
                                                Se certifica que
                        </div>
                                            <div style="font-size: 20px; font-weight: bold; color: #2c3e50; margin: 20px 0; text-decoration: underline;">
                                                [Nombre del Estudiante]
                            </div>
                                            <div style="font-size: 16px; margin-bottom: 30px;">
                                                ha completado exitosamente el curso
                            </div>
                                            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 5px solid #3498db;">
                                                <div style="font-size: 18px; font-weight: bold; color: #2c3e50; margin-bottom: 10px;">
                                                    [Nombre del Curso]
                        </div>
                                                <div style="font-size: 14px; color: #666;">
                                                    Categoría: [Categoría]<br>
                                                    Período: [Fecha Inicio] al [Fecha Fin]<br>
                                                    Profesor: [Nombre Profesor]
                            </div>
                            </div>
                                            <div style="display: flex; justify-content: space-between; margin-top: 40px; padding-top: 20px; border-top: 2px solid #eee;">
                                                <div style="text-align: center; width: 45%;">
                                                    <div style="border-bottom: 2px solid #2c3e50; width: 150px; margin: 0 auto 10px; height: 40px;"></div>
                                                    <div style="font-size: 12px; color: #666; font-weight: bold;">Director General</div>
                        </div>
                                                <div style="text-align: center; width: 45%;">
                                                    <div style="border-bottom: 2px solid #2c3e50; width: 150px; margin: 0 auto 10px; height: 40px;"></div>
                                                    <div style="font-size: 12px; color: #666; font-weight: bold;">Profesor del Curso</div>
                </div>
                </div>
            </div>
        </div>

    
                </div>
                        </div>
                            </div>
                            </div>
            </section>

            <!-- Gestionar Section -->
            <section id="gestionar-section" class="content-section" style="display: none;">
                <div class="row">
                    <!-- Gestión de Cursos Base -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold">Cursos Base</h6>
                                <button class="btn btn-sm btn-primary" onclick="crearCursoBase()">
                                    <i class="bi bi-plus-circle"></i> Registrar
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="cursosbase-tbody">
                                            <!-- Los cursos base se cargarán dinámicamente -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- Gestión de Categorías -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold">Categorías</h6>
                    <button class="btn btn-sm btn-primary" onclick="crearCategoria()">
                        <i class="bi bi-plus-circle"></i> Registar
                    </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="categorias-tbody">
                                            <!-- Las categorías se cargarán dinámicamente -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gestión de Especialidades -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold">Especialidades</h6>
                    <button class="btn btn-sm btn-primary" onclick="crearEspecialidad()">
                        <i class="bi bi-plus-circle"></i> Registar
                    </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="especialidades-tbody">
                                            <!-- Las especialidades se cargarán dinámicamente -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gestión de Municipios -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold">Municipios</h6>
                    <button class="btn btn-sm btn-primary" onclick="crearMunicipio()">
                        <i class="bi bi-plus-circle"></i> Registar
                    </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="municipios-tbody">
                                            <!-- Los municipios se cargarán dinámicamente -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gestión de Niveles -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold">Niveles</h6>
                    <button class="btn btn-sm btn-primary" onclick="crearNivel()">
                        <i class="bi bi-plus-circle"></i> Registar
                    </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nombre</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="niveles-tbody">
                                            <!-- Los niveles se cargarán dinámicamente -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Reportes Section -->
            <section id="reportes-section" class="content-section" style="display: none;">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stats-card primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Total Usuarios</h6>
                                        <h4 id="total-usuarios-reporte">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-people text-primary" style="font-size: 2rem;"></i>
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
                                        <h4 id="cursos-disponibles-reporte">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-book text-success" style="font-size: 2rem;"></i>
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
                                        <h4 id="inscripciones-pendientes-reporte">0</h4>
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
                                        <h6 class="text-muted">Total Docentes</h6>
                                        <h4 id="total-docentes-reporte">0</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-person-badge text-info" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold">Generar Reportes</h6>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary me-2" onclick="mostrarFiltros('reportes')">
                                <i class="bi bi-funnel"></i> Filtrar
                            </button>
                            <button class="btn btn-sm btn-success" onclick="exportarReporte()">
                                <i class="bi bi-file-excel"></i> Exportar Excel
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Estadísticas de Usuarios</h6>
                                <canvas id="usuariosChart" width="400" height="200"></canvas>
                            </div>
                            <div class="col-md-6">
                                <h6>Estadísticas de Cursos</h6>
                                <canvas id="cursosChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h6>Distribución por Municipio</h6>
                                <canvas id="municipiosChart" width="400" height="200"></canvas>
                            </div>
                            <div class="col-md-6">
                                <h6>Solicitudes por Tiempo</h6>
                                <canvas id="tiempoChart" width="400" height="200"></canvas>
                            </div>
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
                                <label for="categoria-curso" class="form-label">Categoría</label>
                                <select class="form-control" id="categoria-curso" disabled>
                                    <option value="">Seleccionar categoría</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="nivel-curso" class="form-label">Nivel (Opcional)</label>
                                <select class="form-control" id="nivel-curso">
                                    <option value="">Sin nivel específico</option>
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
                                <label class="form-label">Días de Clase</label>
                                <div id="dias-semana-group" class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Lunes" id="dia-lun">
                                        <label class="form-check-label" for="dia-lun">Lunes</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Martes" id="dia-mar">
                                        <label class="form-check-label" for="dia-mar">Martes</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Miércoles" id="dia-mie">
                                        <label class="form-check-label" for="dia-mie">Miércoles</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Jueves" id="dia-jue">
                                        <label class="form-check-label" for="dia-jue">Jueves</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Viernes" id="dia-vie">
                                        <label class="form-check-label" for="dia-vie">Viernes</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Sábado" id="dia-sab">
                                        <label class="form-check-label" for="dia-sab">Sábado</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Domingo" id="dia-dom">
                                        <label class="form-check-label" for="dia-dom">Domingo</label>
                                    </div>
                                </div>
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
                    <div class="row mb-3">
                        <div class="col-md-6">
                                <label for="cupo-minimo" class="form-label">Cupo Mínimo</label>
                                <input type="number" class="form-control" id="cupo-minimo" value="5" required>
                        </div>
                        <div class="col-md-6">
                                <label for="duracion-horas" class="form-label">Duración (horas)</label>
                                <input type="number" class="form-control" id="duracion-horas" value="8" required>
                        </div>
                    </div>
                    <div class="mb-3">
                            <label for="foto-curso" class="form-label">Foto del Curso</label>
                            <input type="file" class="form-control" id="foto-curso" accept="image/*">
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

    <!-- Modal Ver Curso -->
    <div class="modal fade" id="verCursoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="verCursoTitulo">Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <img id="verCursoFoto" src="" alt="Foto del Curso" class="img-fluid mb-3 rounded" style="max-height:200px;">
                    <div class="mb-2">
                        <span class="badge" id="verCursoEstado"></span>
                        <span class="badge bg-primary" id="verCursoCategoria"></span>
                    </div>
                    <p><strong>Docente:</strong> <span id="verCursoDocente"></span></p>
                    <p><strong>Cupos:</strong> <span id="verCursoCupos"></span> (mínimo <span id="verCursoCupoMinimo"></span>)</p>
                    <p><strong>Inicio:</strong> <span id="verCursoInicio"></span></p>
                    <p><strong>Fin:</strong> <span id="verCursoFin"></span></p>
                    <p><strong>Precio:</strong> $<span id="verCursoPrecio"></span></p>
                    <p><strong>Días de Clase:</strong> <span id="verCursoDias"></span></p>
                    <p><strong>Hora de Clase:</strong> <span id="verCursoHora"></span></p>
                    <p><strong>Duración:</strong> <span id="verCursoDuracion"></span> horas</p>
                    <p><strong>Descripción:</strong> <span id="verCursoDescripcion"></span></p>
                    <div id="verCursoParticipantes"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin Modal Ver Curso -->

    <!-- Modal Crear Usuario -->
    <div class="modal fade" id="crearUsuarioModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="crearUsuarioForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="usuario-cedula" class="form-label">Cédula *</label>
                                <input type="text" class="form-control" id="usuario-cedula" required onblur="validarCedulaAdmin()">
                                <div class="validation-message" id="usuario-cedula-validation"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="usuario-correo" class="form-label">Correo *</label>
                                <input type="email" class="form-control" id="usuario-correo" required onblur="validarCorreoAdmin()">
                                <div class="validation-message" id="usuario-correo-validation"></div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="usuario-nombre" class="form-label">Nombre *</label>
                                <input type="text" class="form-control" id="usuario-nombre" required>
                            </div>
                            <div class="col-md-6">
                                <label for="usuario-apellido" class="form-label">Apellido *</label>
                                <input type="text" class="form-control" id="usuario-apellido" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="usuario-telefono" class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" id="usuario-telefono" required>
                            </div>
                            <div class="col-md-6">
                                <label for="usuario-fecha-nacimiento" class="form-label">Fecha de Nacimiento *</label>
                                <input type="date" class="form-control" id="usuario-fecha-nacimiento" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="usuario-municipio" class="form-label">Municipio *</label>
                                <select class="form-control" id="usuario-municipio" required>
                                    <option value="">Seleccionar municipio</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="usuario-direccion" class="form-label">Dirección *</label>
                                <input type="text" class="form-control" id="usuario-direccion" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="usuario-tipo" class="form-label">Tipo de Usuario *</label>
                                <select class="form-control" id="usuario-tipo" required onchange="toggleCategoriaDocente()">
                                    <option value="">Seleccionar tipo</option>
                                    <option value="estudiante">Estudiante</option>
                                    <option value="docente">Docente</option>
                                    <option value="administrador">Administrador</option>
                                </select>
                            </div>
                            <div class="col-md-6" id="categoria-docente-container" style="display: none;">
                            <label for="usuario-categoria" class="form-label">Categoría</label>
                            <select class="form-control" id="usuario-categoria">
                            <option value="">Seleccionar categoría</option>
                            </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="usuario-contraseña" class="form-label">Contraseña *</label>
                                <input type="password" class="form-control" id="usuario-contraseña" required>
                            </div>
                            <div class="col-md-6">
                                <label for="usuario-confirmar-contraseña" class="form-label">Confirmar Contraseña *</label>
                                <input type="password" class="form-control" id="usuario-confirmar-contraseña" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="usuario-foto" class="form-label">Foto de Perfil</label>
                            <input type="file" class="form-control" id="usuario-foto" accept="image/*">
                            <div class="form-text">Si no se selecciona una foto, se usará un avatar por defecto</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="crearUsuario()">Crear Usuario</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ver Usuario -->
    <div class="modal fade" id="verUsuarioModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Información del Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="verUsuarioForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="ver-usuario-nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="ver-usuario-nombre" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="ver-usuario-apellido" class="form-label">Apellido</label>
                                <input type="text" class="form-control" id="ver-usuario-apellido" readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="ver-usuario-cedula" class="form-label">Cédula</label>
                                <input type="number" class="form-control" id="ver-usuario-cedula" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="ver-usuario-correo" class="form-label">Correo</label>
                                <input type="email" class="form-control" id="ver-usuario-correo" readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="ver-usuario-telefono" class="form-label">Teléfono</label>
                                <input type="number" class="form-control" id="ver-usuario-telefono" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="ver-usuario-fecha-nacimiento" class="form-label">Fecha de Nacimiento</label>
                                <input type="date" class="form-control" id="ver-usuario-fecha-nacimiento" readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="ver-usuario-municipio" class="form-label">Municipio</label>
                                <select class="form-control" id="ver-usuario-municipio" disabled></select>

                            </div>
                            <div class="col-md-6">
                                <label for="ver-usuario-direccion" class="form-label">Dirección</label>
                                <input type="text" class="form-control" id="ver-usuario-direccion" readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="ver-usuario-tipo" class="form-label">Tipo de Usuario</label>
                                <select class="form-control" id="ver-usuario-tipo" disabled></select>

                            </div>
                            <div class="col-md-6">
                                <label for="ver-usuario-estado" class="form-label">Estado</label>
                                <select class="form-control" id="ver-usuario-estado" disabled></select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="ver-usuario-fecha-registro" class="form-label">Fecha de Registro</label>
                                <input type="text" class="form-control" id="ver-usuario-fecha-registro" readonly>
                            </div>
                            <div class="col-md-6" id="ver-categoria-docente-container" style="display: none;">
                            <label for="ver-usuario-categoria-select" class="form-label">Categoría</label>
                            <select class="form-control" id="ver-usuario-categoria-select" disabled>
                            <option value="">Seleccionar categoría</option>
                            </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="editarUsuario()">Editar Usuario</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear Categoría -->
    <div class="modal fade" id="crearCategoriaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nueva Categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="crearCategoriaForm">
                        <div class="mb-3">
                            <label for="categoria-nombre" class="form-label">Nombre de la Categoría *</label>
                            <input type="text" class="form-control" id="categoria-nombre" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarCategoria()">Crear Categoría</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear Especialidad -->
    <div class="modal fade" id="crearEspecialidadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nueva Especialidad</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="crearEspecialidadForm">
                        <div class="mb-3">
                            <label for="especialidad-nombre" class="form-label">Nombre de la Especialidad *</label>
                            <input type="text" class="form-control" id="especialidad-nombre" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarEspecialidad()">Crear Especialidad</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear Municipio -->
    <div class="modal fade" id="crearMunicipioModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Municipio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="crearMunicipioForm">
                        <div class="mb-3">
                            <label for="municipio-nombre" class="form-label">Nombre del Municipio *</label>
                            <input type="text" class="form-control" id="municipio-nombre" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarMunicipio()">Crear Municipio</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear Nivel -->
    <div class="modal fade" id="crearNivelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Nivel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="crearNivelForm">
                        <div class="mb-3">
                            <label for="nivel-nombre" class="form-label">Nombre del Nivel *</label>
                            <input type="text" class="form-control" id="nivel-nombre" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarNivel()">Crear Nivel</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Crear Curso Base -->
    <div class="modal fade" id="crearCursoBaseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Curso Base</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="crearCursoBaseForm">
                        <div class="mb-3">
                            <label for="cursobase-nombre" class="form-label">Nombre del Curso Base *</label>
                            <input type="text" class="form-control" id="cursobase-nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="cursobase-categoria" class="form-label">Categoría *</label>
                            <select class="form-control" id="cursobase-categoria" required>
                                <option value="">Seleccionar categoría</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarCursoBase()">Registrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modales de Edición -->
    <!-- Modal Editar Categoría -->
    <div class="modal fade" id="editarCategoriaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editarCategoriaForm">
                        <input type="hidden" id="editar-categoria-id">
                        <div class="mb-3">
                            <label for="editar-categoria-nombre" class="form-label">Nombre de la Categoría *</label>
                            <input type="text" class="form-control" id="editar-categoria-nombre" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarEdicionCategoria()">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Especialidad -->
    <div class="modal fade" id="editarEspecialidadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Especialidad</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editarEspecialidadForm">
                        <input type="hidden" id="editar-especialidad-id">
                        <div class="mb-3">
                            <label for="editar-especialidad-nombre" class="form-label">Nombre de la Especialidad *</label>
                            <input type="text" class="form-control" id="editar-especialidad-nombre" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarEdicionEspecialidad()">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Municipio -->
    <div class="modal fade" id="editarMunicipioModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Municipio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editarMunicipioForm">
                        <input type="hidden" id="editar-municipio-id">
                        <div class="mb-3">
                            <label for="editar-municipio-nombre" class="form-label">Nombre del Municipio *</label>
                            <input type="text" class="form-control" id="editar-municipio-nombre" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarEdicionMunicipio()">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Nivel -->
    <div class="modal fade" id="editarNivelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Nivel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editarNivelForm">
                        <input type="hidden" id="editar-nivel-id">
                        <div class="mb-3">
                            <label for="editar-nivel-nombre" class="form-label">Nombre del Nivel *</label>
                            <input type="text" class="form-control" id="editar-nivel-nombre" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarEdicionNivel()">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Curso Base -->
    <div class="modal fade" id="editarCursoBaseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Curso Base</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editarCursoBaseForm">
                        <input type="hidden" id="editar-cursobase-id">
                        <div class="mb-3">
                            <label for="editar-cursobase-nombre" class="form-label">Nombre del Curso Base *</label>
                            <input type="text" class="form-control" id="editar-cursobase-nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="editar-cursobase-categoria" class="form-label">Categoría *</label>
                            <select class="form-control" id="editar-cursobase-categoria" required>
                                <option value="">Seleccionar categoría</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarEdicionCursoBase()">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        // Utilidad: obtener fecha YYYY-MM-DD en una zona horaria dada
        function obtenerFechaTzYYYYMMDD(timeZone) {
            try {
                const fmt = new Intl.DateTimeFormat('en-CA', {
                    timeZone,
                    year: 'numeric', month: '2-digit', day: '2-digit'
                });
                // Formatea y devuelve en formato ISO de fecha (YYYY-MM-DD)
                return fmt.format(new Date());
            } catch (e) {
                // Fallback si Intl falla
                const d = new Date();
                const yyyy = d.getFullYear();
                const mm = String(d.getMonth() + 1).padStart(2, '0');
                const dd = String(d.getDate()).padStart(2, '0');
                return `${yyyy}-${mm}-${dd}`;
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

        // Actualizar vista de cursos con cards
        function actualizarVistaCursos(lista = null) {
            const container = document.getElementById('courses-container');
            if (!container) return;
            container.innerHTML = '';

            const source = Array.isArray(lista) ? lista : cursos;

            source.forEach(curso => {
                const col = document.createElement('div');
                col.className = 'col-md-6 col-lg-4 mb-4';

                const estadoBadge = curso.estado === 'disponible' ? 'bg-success' : (curso.estado === 'en_curso' ? 'bg-info text-dark' : 'bg-secondary');
                const cuposText = `${curso.participantes_inscritos || 0}/${curso.cupo_maximo} cupos`;
                const fechaInicio = new Date(curso.fecha_inicio).toLocaleDateString();
                const fechaFin = new Date(curso.fecha_fin).toLocaleDateString();
                const categoria = curso.categoria_nombre ? `<span class="badge bg-primary me-2">${curso.categoria_nombre}</span>` : '';
                const foto = curso.foto_url ? `uploads/cursos/${curso.foto_url}` : 'https://via.placeholder.com/300x180/e9ecef/6c757d?text=Curso';

                col.innerHTML = `
                    <div class="card course-card h-100">
                        <img src="${foto}" class="card-img-top course-img" alt="Curso">
                        <div class="card-body">
                            <h5 class="card-title">${curso.nombre_curso}</h5>
                            <div class="mb-2">${categoria}<small class="text-muted">${curso.dias_clase} • ${curso.hora_clase}</small></div>
                            <p class="card-text"><strong>Docente:</strong> ${curso.nombre_profesor} ${curso.apellido_profesor}</p>
                            <p class="card-text"><small class="text-muted"><strong>Inicio:</strong> ${fechaInicio} | <strong>Fin:</strong> ${fechaFin}</small></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge ${estadoBadge}">${(curso.estado || '').replace('_',' ').toUpperCase()}</span>
                                <span class="text-muted">${cuposText}</span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#verCursoModal" data-course-id="ID_DEL_CURSO">
                                        <i class="bi bi-eye"></i> Ver
                                    </button>                                <div>
                                    <button class="btn btn-sm btn-warning me-2" onclick="editarCurso(${curso.id})"><i class="bi bi-pencil"></i> Editar</button>
                                    <button class="btn btn-sm btn-danger" onclick="eliminarCurso(${curso.id})"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(col);
            });
        }

        async function verCurso(id) {
            try {
                // Reutiliza obtener_cursos y filtra por id. Alternativamente, crea endpoint específico si hace falta.
                if (!cursos || cursos.length === 0) {
                    const result = await apiRequest('obtener_cursos');
                    cursos = result.success ? result.data : [];
                }
                const curso = cursos.find(c => String(c.id) == String(id));
                if (!curso) return;

                const placeholderSvg = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='600' height='300'><rect width='100%25' height='100%25' fill='%23e9ecef'/><text x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%236c757d' font-size='24' font-family='Arial'>Curso</text></svg>";
                const foto = curso.foto_url ? (curso.foto_url.startsWith('http') ? curso.foto_url : `uploads/cursos/${curso.foto_url}`) : placeholderSvg;
                document.getElementById('ver-curso-foto').src = foto;
                document.getElementById('ver-curso-titulo').textContent = curso.nombre_curso;
                const estadoBadge = document.getElementById('ver-curso-estado');
                estadoBadge.textContent = (curso.estado || '').replace('_',' ').toUpperCase();
                estadoBadge.className = 'badge ' + (curso.estado === 'disponible' ? 'bg-success' : (curso.estado === 'en_curso' ? 'bg-info text-dark' : 'bg-secondary'));

                document.getElementById('ver-curso-docente').textContent = `${curso.nombre_profesor} ${curso.apellido_profesor}`;
                const catBadge = document.getElementById('ver-curso-categoria-badge');
                if (curso.categoria_nombre) {
                    catBadge.textContent = curso.categoria_nombre;
                    catBadge.style.display = 'inline-block';
                } else {
                    catBadge.style.display = 'none';
                }
                document.getElementById('ver-curso-cupos').textContent = `${curso.participantes_inscritos || 0}/${curso.cupo_maximo}`;
                document.getElementById('ver-curso-cupo-minimo').textContent = `${curso.cupo_minimo || 0}`;
                document.getElementById('ver-curso-inicio').textContent = new Date(curso.fecha_inicio).toLocaleDateString();
                document.getElementById('ver-curso-fin').textContent = new Date(curso.fecha_fin).toLocaleDateString();
                document.getElementById('ver-curso-precio').textContent = Number(curso.precio || 0).toLocaleString();
                document.getElementById('ver-curso-dias').textContent = curso.dias_clase || '-';
                document.getElementById('ver-curso-hora').textContent = curso.hora_clase || '-';
                document.getElementById('ver-curso-duracion').textContent = curso.duracion_horas || '0';
                document.getElementById('ver-curso-descripcion').textContent = curso.descripcion_adicional || '';

                // Participantes: si no lo tienes, podrías llamar a obtener_participantes por curso; aquí mostramos número
                const partDiv = document.getElementById('ver-curso-participantes');
                partDiv.innerHTML = `<div class="text-muted">Participantes inscritos: ${curso.participantes_inscritos || 0}</div>`;

                const modal = new bootstrap.Modal(document.getElementById('verCursoModal'));
                modal.show();
            } catch (e) {
                console.error('Error al ver curso', e);
            }
        }
        // Exponer para manejo desde botones dinámicos
        window.verCurso = verCurso;
        // Rellenar modal estilo admin - copia al abrir
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-bs-target="#viewCourseModal"][data-course-id]');
            if (!btn) return;
            const id = btn.getAttribute('data-course-id');
            const curso = (cursos || []).find(c => String(c.id) == String(id));
            if (!curso) return;
            const imgEl = document.querySelector('#viewCourseModal .modal-body img');
            if (imgEl) {
                const fallback = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='600' height='300'><rect width='100%25' height='100%25' fill='%23321fdb'/><text x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23ffffff' font-size='24' font-family='Arial'>" + (curso.nombre_curso || 'Curso') + "</text></svg>";
                imgEl.src = curso.foto_url ? (curso.foto_url.startsWith('http') ? curso.foto_url : `uploads/cursos/${curso.foto_url}`) : fallback;
            }
            const modalBody = document.querySelector('#viewCourseModal .modal-body');
            if (modalBody) {
                // Docente, categoría, capacidad, fechas, precio
                const docente = `${curso.nombre_profesor || ''} ${curso.apellido_profesor || ''}`.trim();
                modalBody.querySelector('h4')?.replaceChildren(document.createTextNode(curso.nombre_curso || ''));
                const badge = document.querySelector('#viewCourseModal .badge');
                if (badge) {
                    badge.textContent = (curso.estado || '').replace('_',' ').toUpperCase();
                    badge.className = 'badge ' + (curso.estado === 'disponible' ? 'bg-success' : (curso.estado === 'en_curso' ? 'bg-info text-dark' : 'bg-secondary'));
                }
                const ps = modalBody.querySelectorAll('p');
                if (ps.length >= 6) {
                    ps[0].innerHTML = `<strong>Docente:</strong> ${docente || '-'}`;
                    ps[1].innerHTML = `<strong>Categoría:</strong> ${curso.categoria_nombre || '-'}`;
                    ps[2].innerHTML = `<strong>Capacidad:</strong> ${curso.cupo_maximo || 0} estudiantes`;
                    ps[3].innerHTML = `<strong>Inicio:</strong> ${new Date(curso.fecha_inicio).toLocaleDateString()}`;
                    ps[4].innerHTML = `<strong>Fin:</strong> ${new Date(curso.fecha_fin).toLocaleDateString()}`;
                    ps[5].innerHTML = `<strong>Valor:</strong> $${Number(curso.precio || 0).toLocaleString()}`;
                }
            }
        });

        // Filtrar cursos en frontend
        function filtrarCursos(filtroEstado = 'todos', filtroBusqueda = '') {
            let filtrados = cursos;
            if (filtroEstado !== 'todos') {
                filtrados = filtrados.filter(c => c.estado === filtroEstado);
            }
            if (filtroBusqueda) {
                const busq = filtroBusqueda.toLowerCase();
                filtrados = filtrados.filter(c =>
                    (c.nombre_curso && c.nombre_curso.toLowerCase().includes(busq)) ||
                    ((c.nombre_profesor + ' ' + c.apellido_profesor).toLowerCase().includes(busq))
                );
            }
            actualizarVistaCursos(filtrados);
        }

        // Cargar datos del modal de crear curso
        let cursosBaseCache = [];
        async function cargarDatosModalCurso() {
            try {
                // Cargar cursos base
                const resultCursos = await apiRequest('obtener_cursos_base');
                if (resultCursos.success) {
                    cursosBaseCache = resultCursos.data || [];
                    const selectCursoBase = document.getElementById('curso-base');
                    selectCursoBase.innerHTML = '<option value="">Seleccionar curso base</option>';
                    cursosBaseCache.forEach(curso => {
                        const option = document.createElement('option');
                        option.value = curso.id;
                        option.textContent = curso.nombre;
                        selectCursoBase.appendChild(option);
                    });
                    // Sincronizar categoría al cambiar curso base
                    const selectCategoria = document.getElementById('categoria-curso');
                    selectCursoBase.onchange = () => {
                        const idSel = Number(selectCursoBase.value);
                        const cb = cursosBaseCache.find(c => Number(c.id) === idSel);
                        if (cb && cb.categoria_id) {
                            selectCategoria.value = String(cb.categoria_id);
                        }
                    };
                }

                // Cargar profesores
                const resultProfesores = await apiRequest('obtener_profesores');
                if (resultProfesores.success) {
                    const selectProfesor = document.getElementById('profesor-curso');
                    selectProfesor.innerHTML = '<option value="">Seleccionar profesor</option>';
                    resultProfesores.data.forEach(profesor => {
                        const option = document.createElement('option');
                        option.value = profesor.id;
                        option.textContent = `${profesor.nombre} ${profesor.apellido}${profesor.especialidad ? ' - ' + profesor.especialidad : ''}`;
                        selectProfesor.appendChild(option);
                    });
                }

                // Cargar categorías
                const resultCategorias = await apiRequest('obtener_categorias');
                if (resultCategorias.success) {
                    const selectCategoria = document.getElementById('categoria-curso');
                    selectCategoria.innerHTML = '<option value="">Seleccionar categoría</option>';
                    resultCategorias.data.forEach(categoria => {
                        const option = document.createElement('option');
                        option.value = categoria.id;
                        option.textContent = categoria.nombre;
                        selectCategoria.appendChild(option);
                    });
                    // Si ya hay un curso base seleccionado, aplicar su categoría
                    const idSel = Number(document.getElementById('curso-base').value);
                    const cb = cursosBaseCache.find(c => Number(c.id) === idSel);
                    if (cb && cb.categoria_id) {
                        selectCategoria.value = String(cb.categoria_id);
                    }
                }
            } catch (error) {
                console.error('Error al cargar datos del modal:', error);
            }
        }

        // Cargar datos del modal de crear usuario
        async function cargarDatosModalUsuario() {
            try {
                // Cargar municipios
                const resultMunicipios = await apiRequest('obtener_municipios');
                if (resultMunicipios.success) {
                    const selectMunicipio = document.getElementById('usuario-municipio');
                    selectMunicipio.innerHTML = '<option value="">Seleccionar municipio</option>';
                    resultMunicipios.data.forEach(municipio => {
                        const option = document.createElement('option');
                        option.value = municipio.nombre;
                        option.textContent = municipio.nombre;
                        selectMunicipio.appendChild(option);
                    });
                }

                // Cargar categorías (para docentes)
                const resultCategorias = await apiRequest('obtener_categorias');
                if (resultCategorias.success) {
                    const selectCategoria = document.getElementById('usuario-categoria');
                    selectCategoria.innerHTML = '<option value="">Seleccionar categoría</option>';
                    resultCategorias.data.forEach(categoria => {
                        const option = document.createElement('option');
                        option.value = categoria.id;
                        option.textContent = categoria.nombre;
                        selectCategoria.appendChild(option);
                    });
                }
            } catch (error) {
                console.error('Error al cargar datos del modal de usuario:', error);
            }
        }

        // Cargar usuarios (ahora muestra todos, activos e inactivos)
        async function cargarUsuarios(filtroEstado = 'todos', filtroRol = 'todos', filtroBusqueda = '') {
            try {
                const result = await apiRequest('obtener_usuarios');
                if (result.success) {
                    usuarios = result.data;

                    // Filtrado en frontend
                    let filtrados = usuarios;
                    if (filtroEstado !== 'todos') {
                        filtrados = filtrados.filter(u => u.estado === filtroEstado);
                    }
                    if (filtroRol !== 'todos') {
                        filtrados = filtrados.filter(u => u.rol === filtroRol);
                    }
                    if (filtroBusqueda) {
                        const busq = filtroBusqueda.toLowerCase();
                        filtrados = filtrados.filter(u =>
                            (u.nombre && u.nombre.toLowerCase().includes(busq)) ||
                            (u.apellido && u.apellido.toLowerCase().includes(busq)) ||
                            (u.cedula && u.cedula.toString().includes(busq))
                        );
                    }
                    actualizarVistaUsuarios(filtrados);
                }
            } catch (error) {
                console.error('Error al cargar usuarios:', error);
            }
        }

        // Actualizar vista de usuarios (sin cambios, solo recibe el array filtrado)
        function actualizarVistaUsuarios(lista) {
            const tbody = document.getElementById('usuarios-tbody');
            tbody.innerHTML = '';

            lista.forEach(usuario => {
                const row = document.createElement('tr');
                const actionBtn = usuario.estado === 'activo'
                    ? `<button class="btn btn-sm btn-danger" onclick="desactivarUsuario(${usuario.id})"><i class=\"bi bi-person-x\"></i></button>`
                    : `<button class=\"btn btn-sm btn-success\" onclick=\"activarUsuario(${usuario.id})\"><i class=\"bi bi-person-check\"></i></button>`;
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
                        <button class="btn btn-sm btn-info" onclick="verUsuario(${usuario.id})">
                            <i class="bi bi-eye"></i>
                        </button>
                        ${actionBtn}
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Modal unificado de filtros para usuarios y cursos
        function mostrarFiltros(seccion) {
            const isUsuarios = seccion === 'usuarios';
            const titulo = isUsuarios ? 'Filtrar Usuarios' : 'Filtrar Cursos';

            let inner = '';
            if (isUsuarios) {
                inner = `
                        <div class="mb-3">
                            <label for="filtro-estado" class="form-label">Estado:</label>
                            <select id="filtro-estado" class="form-control">
                                <option value="todos">Todos</option>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="filtro-rol" class="form-label">Rol:</label>
                            <select id="filtro-rol" class="form-control">
                                <option value="todos">Todos</option>
                                <option value="estudiante">Estudiante</option>
                                <option value="docente">Docente</option>
                                <option value="administrador">Administrador</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="filtro-busqueda" class="form-label">Nombre o Cédula:</label>
                            <input type="text" class="form-control" id="filtro-busqueda" placeholder="Buscar por nombre o cédula">
                        </div>
                `;
            } else {
                inner = `
                    <div class="mb-3">
                        <label for="filtro-estado-curso" class="form-label">Estado:</label>
                        <select id="filtro-estado-curso" class="form-control">
                            <option value="todos">Todos</option>
                            <option value="disponible">Disponible</option>
                            <option value="en_curso">En Curso</option>
                            <option value="terminado">Terminado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="filtro-busqueda-curso" class="form-label">Curso o Profesor:</label>
                        <input type="text" class="form-control" id="filtro-busqueda-curso" placeholder="Buscar por nombre de curso o profesor">
                    </div>
                `;
            }

            const html = `
                <div id="filtro-modal" style="padding:20px; background:#fff; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); z-index:9999; min-width:320px; max-width:90vw;">
                    <h5>${titulo}</h5>
                    ${inner}
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-secondary me-2" id="btn-cerrar-filtros">Cerrar</button>
                            <button class="btn btn-primary" id="btn-aplicar-filtros">Aplicar Filtros</button>
                        </div>
                    </div>
                `;
            const overlay = document.createElement('div');
            overlay.innerHTML = html;
            overlay.style.position = 'fixed';
            overlay.style.top = '0';
            overlay.style.left = '0';
            overlay.style.width = '100vw';
            overlay.style.height = '100vh';
            overlay.style.background = 'rgba(0,0,0,0.2)';
            overlay.style.zIndex = '9998';
            document.body.appendChild(overlay);

            overlay.querySelector('#btn-cerrar-filtros').onclick = function() {
                document.body.removeChild(overlay);
            };
            overlay.querySelector('#btn-aplicar-filtros').onclick = function() {
                if (isUsuarios) {
                    const estado = overlay.querySelector('#filtro-estado').value;
                    const rol = overlay.querySelector('#filtro-rol').value;
                    const busqueda = overlay.querySelector('#filtro-busqueda').value.trim();
                    cargarUsuarios(estado, rol, busqueda);
            } else {
                    const estadoCurso = overlay.querySelector('#filtro-estado-curso').value;
                    const busquedaCurso = overlay.querySelector('#filtro-busqueda-curso').value.trim();
                    filtrarCursos(estadoCurso, busquedaCurso);
            }
                document.body.removeChild(overlay);
            };
        }

        async function verUsuario(id) {
            // Trae los datos del usuario y los muestra en el modal
            const result = await apiRequest('obtener_usuario', 'POST', { id });
            if (result.success) {
                const usuario = result.data;

                // Cargar municipios en el select
                const municipiosResult = await apiRequest('obtener_municipios');
                const municipioSelect = document.getElementById('ver-usuario-municipio');
                municipioSelect.innerHTML = '';
                if (municipiosResult.success) {
                    municipiosResult.data.forEach(m => {
                        const option = document.createElement('option');
                        option.value = m.nombre;
                        option.textContent = m.nombre;
                        municipioSelect.appendChild(option);
                    });
                }
                municipioSelect.value = usuario.municipio;

                // Estado select
                const estadoSelect = document.getElementById('ver-usuario-estado');
                estadoSelect.innerHTML = `
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                `;
                estadoSelect.value = usuario.estado;

                // Tipo de usuario select
                const tipoSelect = document.getElementById('ver-usuario-tipo');
                tipoSelect.innerHTML = `
                    <option value="estudiante">Estudiante</option>
                    <option value="docente">Docente</option>
                    <option value="administrador">Administrador</option>
                `;
                tipoSelect.value = usuario.rol;

                document.getElementById('ver-usuario-nombre').value = usuario.nombre;
                document.getElementById('ver-usuario-apellido').value = usuario.apellido;
                document.getElementById('ver-usuario-cedula').value = usuario.cedula;
                document.getElementById('ver-usuario-correo').value = usuario.correo;
                document.getElementById('ver-usuario-telefono').value = usuario.telefono || '';
                document.getElementById('ver-usuario-fecha-nacimiento').value = usuario.fecha_nacimiento || '';
                document.getElementById('ver-usuario-direccion').value = usuario.direccion || '';
                document.getElementById('ver-usuario-fecha-registro').value = usuario.fecha_registro || '';

                // Preparar categorías select
                const catContainer = document.getElementById('ver-categoria-docente-container');
                const catSelect = document.getElementById('ver-usuario-categoria-select');
                catSelect.innerHTML = '<option value="">Seleccionar categoría</option>';
                const catResult = await apiRequest('obtener_categorias');
                if (catResult.success) {
                    catResult.data.forEach(cat => {
                        const opt = document.createElement('option');
                        opt.value = cat.id;
                        opt.textContent = cat.nombre;
                        catSelect.appendChild(opt);
                    });
                }
                if (usuario.rol === 'docente') {
                    catContainer.style.display = 'block';
                    if (usuario.categoria_id) {
                        catSelect.value = String(usuario.categoria_id);
                    }
                } else {
                    catContainer.style.display = 'none';
                }

                // Bloquea los campos
                document.querySelectorAll('#verUsuarioForm input, #verUsuarioForm select').forEach(input => input.readOnly = true);
                document.querySelectorAll('#verUsuarioForm select').forEach(select => select.disabled = true);

                // Muestra solo el botón "Editar Usuario"
                const modalFooter = document.querySelector('#verUsuarioModal .modal-footer');
                modalFooter.innerHTML = `
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="habilitarEdicionUsuario(${usuario.id})">Editar Usuario</button>
                `;
                const modal = new bootstrap.Modal(document.getElementById('verUsuarioModal'));
                modal.show();
            } else {
                alert('Error: ' + result.message);
            }
        }

        function habilitarEdicionUsuario(id) {
            // Desbloquea los campos para edición
            document.querySelectorAll('#verUsuarioForm input, #verUsuarioForm select').forEach(input => {
                input.readOnly = false;
                input.disabled = false;
            });
            // Si rol es docente, requerir categoría
            const tipoSelect = document.getElementById('ver-usuario-tipo');
            const catContainer = document.getElementById('ver-categoria-docente-container');
            const catSelect = document.getElementById('ver-usuario-categoria-select');
            const onTipoChange = () => {
                if (tipoSelect.value === 'docente') {
                    if (catContainer) catContainer.style.display = 'block';
                    if (catSelect) catSelect.required = true;
                } else {
                    if (catContainer) catContainer.style.display = 'none';
                    if (catSelect) {
                        catSelect.required = false;
                        catSelect.value = '';
                    }
                }
            };
            tipoSelect.addEventListener('change', onTipoChange);
            onTipoChange();
            // Cambia el footer para mostrar el botón "Guardar Cambios"
            const modalFooter = document.querySelector('#verUsuarioModal .modal-footer');
            modalFooter.innerHTML = `
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="guardarCambiosUsuario(${id})">Guardar Cambios</button>
            `;
        }

        async function guardarCambiosUsuario(id) {
            // Validación
            const nombre = document.getElementById('ver-usuario-nombre').value.trim();
            const apellido = document.getElementById('ver-usuario-apellido').value.trim();
            const correo = document.getElementById('ver-usuario-correo').value.trim();
            const telefono = document.getElementById('ver-usuario-telefono').value.trim();
            const municipio = document.getElementById('ver-usuario-municipio').value;
            const tipo = document.getElementById('ver-usuario-tipo').value;
            const estado = document.getElementById('ver-usuario-estado').value;
            const categoriaId = document.getElementById('ver-usuario-categoria-select').value;

            if (!nombre || !apellido || !correo || !municipio || !tipo || !estado) {
                alert('Todos los campos obligatorios deben estar completos.');
                return;
            }
            if (!/^\d+$/.test(telefono)) {
                alert('El teléfono debe contener solo números.');
                return;
            }
            if (tipo === 'docente' && !categoriaId) {
            alert('Debe seleccionar una categoría.');
            return;
            }

            const datos = {
                id,
                nombre,
                apellido,
                correo,
                telefono,
                fecha_nacimiento: document.getElementById('ver-usuario-fecha-nacimiento').value,
                municipio,
                direccion: document.getElementById('ver-usuario-direccion').value,
                tipo,
                estado,
                categoria_id: tipo === 'docente' ? Number(categoriaId) : null
            };
            const result = await apiRequest('editar_usuario', 'POST', datos);
            if (result.success) {
                alert('Usuario editado exitosamente');
                bootstrap.Modal.getInstance(document.getElementById('verUsuarioModal')).hide();
                cargarUsuarios();
            } else {
                alert('Error: ' + result.message);
            }
        }

        async function desactivarUsuario(id) {
            if (confirm('¿Seguro que deseas desactivar este usuario?')) {
                const result = await apiRequest('desactivar_usuario', 'POST', { id });
                if (result.success) {
                    alert('Usuario desactivado');
                    cargarUsuarios();
                } else {
                    alert('Error: ' + result.message);
                }
            }
        }

        async function activarUsuario(id) {
            if (confirm('¿Seguro que deseas activar este usuario?')) {
                const result = await apiRequest('activar_usuario', 'POST', { id });
                if (result.success) {
                    alert('Usuario activado');
                    cargarUsuarios();
                } else {
                    alert('Error: ' + result.message);
                }
            }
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
                case 'plantillas':
                    cargarPlantilla();
                    break;
                case 'gestionar':
                    cargarGestionar();
                    break;
                case 'reportes':
                    cargarReportes();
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
            const fecha_inicio = document.getElementById('fecha-inicio-curso').value;
            const fecha_fin = document.getElementById('fecha-fin-curso').value;
            const tz = 'America/New_York';
            const todayTz = obtenerFechaTzYYYYMMDD(tz);
            if (!fecha_inicio || !fecha_fin) {
                alert('Debe seleccionar fecha de inicio y fecha de fin.');
                return;
            }
            if (fecha_inicio < todayTz) {
                alert('La fecha de inicio no puede ser anterior a hoy.');
                return;
            }
            if (fecha_fin < fecha_inicio) {
                alert('La fecha de fin no puede ser anterior a la fecha de inicio.');
                return;
            }

            const diasSeleccionados = Array.from(document.querySelectorAll('#dias-semana-group input[type="checkbox"]:checked')).map(cb => cb.value);
            if (diasSeleccionados.length === 0) {
                alert('Seleccione al menos un día de clase.');
                return;
            }

            const formData = new FormData();
            formData.append('curso_base_id', document.getElementById('curso-base').value);
            formData.append('profesor_id', document.getElementById('profesor-curso').value);
            formData.append('categoria_id', document.getElementById('categoria-curso').value);
            formData.append('fecha_inicio', fecha_inicio);
            formData.append('fecha_fin', fecha_fin);
            formData.append('dias_clase', diasSeleccionados.join(', '));
            formData.append('hora_clase', document.getElementById('hora-clase').value);
            formData.append('precio', document.getElementById('precio-curso').value);
            formData.append('cupo_maximo', document.getElementById('cupo-maximo').value);
            formData.append('cupo_minimo', document.getElementById('cupo-minimo').value);
            formData.append('duracion_horas', document.getElementById('duracion-horas').value);
            formData.append('descripcion_adicional', document.getElementById('descripcion-curso').value);
            formData.append('nivel_id', document.getElementById('nivel-curso').value);

            const foto = document.getElementById('foto-curso').files[0];
            if (foto) formData.append('foto', foto);

            fetch('backend/api.php?action=crear_curso', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
                .then(result => {
            if (result.success) {
                        alert('Curso creado exitosamente');
                        bootstrap.Modal.getInstance(document.getElementById('crearCursoModal')).hide();
                        cargarCursos();
            } else {
                alert('Error: ' + result.message);
            }
            })
            .catch(err => {
                console.error(err);
                alert('Error de conexión');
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

        // Funciones de plantillas de certificados
        async function cargarPlantilla() {
            try {
                const result = await apiRequest('obtener_plantilla_certificado');
                if (result.success && result.plantilla) {
                    const plantilla = result.plantilla;
                    document.getElementById('plantilla-titulo').value = plantilla.titulo;
                    document.getElementById('plantilla-subtitulo').value = plantilla.subtitulo;
                    document.getElementById('plantilla-contenido').value = plantilla.contenido;
                    document.getElementById('plantilla-firma-director').value = plantilla.firma_director;
                    document.getElementById('plantilla-firma-profesor').value = plantilla.firma_profesor;
                    document.getElementById('plantilla-fecha-emision').value = plantilla.fecha_emision;
                    document.getElementById('plantilla-codigo-certificado').value = plantilla.codigo_certificado;
                    document.getElementById('plantilla-logo-url').value = plantilla.logo_url;
                    document.getElementById('plantilla-color-principal').value = plantilla.color_principal;
                    document.getElementById('plantilla-color-secundario').value = plantilla.color_secundario;
                    document.getElementById('plantilla-fuente-titulo').value = plantilla.fuente_titulo;
                    document.getElementById('plantilla-fuente-contenido').value = plantilla.fuente_contenido;
                    document.getElementById('plantilla-tamaño-titulo').value = plantilla.tamaño_titulo;
                    document.getElementById('plantilla-tamaño-contenido').value = plantilla.tamaño_contenido;
                    
                    // Actualizar vista previa
                    previsualizarPlantilla();
                }
            } catch (error) {
                console.error('Error al cargar plantilla:', error);
            }
        }

        async function guardarPlantilla() {
            try {
                const plantillaData = {
                    titulo: document.getElementById('plantilla-titulo').value,
                    subtitulo: document.getElementById('plantilla-subtitulo').value,
                    contenido: document.getElementById('plantilla-contenido').value,
                    firma_director: document.getElementById('plantilla-firma-director').value,
                    firma_profesor: document.getElementById('plantilla-firma-profesor').value,
                    fecha_emision: document.getElementById('plantilla-fecha-emision').value,
                    codigo_certificado: document.getElementById('plantilla-codigo-certificado').value,
                    logo_url: document.getElementById('plantilla-logo-url').value,
                    color_principal: document.getElementById('plantilla-color-principal').value,
                    color_secundario: document.getElementById('plantilla-color-secundario').value,
                    fuente_titulo: document.getElementById('plantilla-fuente-titulo').value,
                    fuente_contenido: document.getElementById('plantilla-fuente-contenido').value,
                    tamaño_titulo: document.getElementById('plantilla-tamaño-titulo').value,
                    tamaño_contenido: document.getElementById('plantilla-tamaño-contenido').value
                };

                const result = await apiRequest('guardar_plantilla_certificado', 'POST', plantillaData);
                    if (result.success) {
                    alert('Plantilla guardada exitosamente');
                    previsualizarPlantilla();
                    } else {
                    alert('Error al guardar plantilla: ' + result.message);
                    }
                } catch (error) {
                console.error('Error al guardar plantilla:', error);
                alert('Error al guardar plantilla');
            }
        }

        function previsualizarPlantilla() {
            const titulo = document.getElementById('plantilla-titulo').value;
            const subtitulo = document.getElementById('plantilla-subtitulo').value;
            const contenido = document.getElementById('plantilla-contenido').value;
            const firmaDirector = document.getElementById('plantilla-firma-director').value;
            const firmaProfesor = document.getElementById('plantilla-firma-profesor').value;
            const colorPrincipal = document.getElementById('plantilla-color-principal').value;
            const colorSecundario = document.getElementById('plantilla-color-secundario').value;
            const fuenteTitulo = document.getElementById('plantilla-fuente-titulo').value;
            const fuenteContenido = document.getElementById('plantilla-fuente-contenido').value;
            const tamañoTitulo = document.getElementById('plantilla-tamaño-titulo').value;
            const tamañoContenido = document.getElementById('plantilla-tamaño-contenido').value;

            const preview = document.getElementById('preview-certificado');
            preview.innerHTML = `
                <div style="font-family: ${fuenteTitulo}; font-size: ${tamañoTitulo}; font-weight: bold; color: ${colorPrincipal}; margin-bottom: 20px;">
                    ${titulo}
                </div>
                <div style="font-family: ${fuenteContenido}; font-size: ${tamañoContenido}; color: ${colorSecundario}; margin-bottom: 30px; font-style: italic;">
                    ${subtitulo}
                </div>
                <div style="font-family: ${fuenteContenido}; font-size: 20px; font-weight: bold; color: ${colorPrincipal}; margin: 20px 0; text-decoration: underline;">
                    [Nombre del Estudiante]
                </div>
                <div style="font-family: ${fuenteContenido}; font-size: ${tamañoContenido}; margin-bottom: 30px;">
                    ${contenido}
                </div>
                <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 5px solid #3498db;">
                    <div style="font-family: ${fuenteContenido}; font-size: 18px; font-weight: bold; color: #2c3e50; margin-bottom: 10px;">
                        [Nombre del Curso]
                    </div>
                    <div style="font-family: ${fuenteContenido}; font-size: 14px; color: #666;">
                        Categoría: [Categoría]<br>
                        Período: [Fecha Inicio] al [Fecha Fin]<br>
                        Profesor: [Nombre Profesor]
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 40px; padding-top: 20px; border-top: 2px solid #eee;">
                    <div style="text-align: center; width: 45%;">
                        <div style="border-bottom: 2px solid #2c3e50; width: 150px; margin: 0 auto 10px; height: 40px;"></div>
                        <div style="font-family: ${fuenteContenido}; font-size: 12px; color: #666; font-weight: bold;">${firmaDirector}</div>
                    </div>
                    <div style="text-align: center; width: 45%;">
                        <div style="border-bottom: 2px solid #2c3e50; width: 150px; margin: 0 auto 10px; height: 40px;"></div>
                        <div style="font-family: ${fuenteContenido}; font-size: 12px; color: #666; font-weight: bold;">${firmaProfesor}</div>
                    </div>
                </div>
            `;
        }

        function editarPlantilla() {
            // Cargar datos de la plantilla actual
            cargarPlantilla();
        }

        // Funciones de gestión
        async function cargarGestionar() {
            await cargarCategorias();
            await cargarEspecialidades();
            await cargarMunicipios();
            await cargarNiveles();
            await cargarCursosBase();
        }

        async function cargarCategorias() {
            try {
                const result = await apiRequest('obtener_categorias');
                if (result.success) {
                    actualizarVistaCategorias(result.data);
                }
            } catch (error) {
                console.error('Error al cargar categorías:', error);
            }
        }

        async function cargarEspecialidades() {
            try {
                const result = await apiRequest('obtener_especialidades');
                if (result.success) {
                    actualizarVistaEspecialidades(result.data);
                }
            } catch (error) {
                console.error('Error al cargar especialidades:', error);
            }
        }

        async function cargarMunicipios() {
            try {
                const result = await apiRequest('obtener_municipios');
                if (result.success) {
                    actualizarVistaMunicipios(result.data);
                }
            } catch (error) {
                console.error('Error al cargar municipios:', error);
            }
        }

        async function cargarNiveles() {
            try {
                const result = await apiRequest('obtener_niveles');
                if (result.success) {
                    actualizarVistaNiveles(result.data);
                }
            } catch (error) {
                console.error('Error al cargar niveles:', error);
            }
        }
        async function cargarCursosBase() {
            try {
                const result = await apiRequest('obtener_cursos_base');
                if (result.success) {
                    actualizarVistaCursosBase(result.data);
                }
            } catch (error) {
                console.error('Error al cargar cursos base:', error);
            }
        }

        async function cargarNivelesParaCurso() {
            try {
                const result = await apiRequest('obtener_niveles');
                if (result.success) {
                    const select = document.getElementById('nivel-curso');
                    select.innerHTML = '<option value="">Sin nivel específico</option>';
                    
                    result.data.forEach(nivel => {
                        if (nivel.estado === 'activo') {
                            const option = document.createElement('option');
                            option.value = nivel.id;
                            option.textContent = nivel.nombre;
                            select.appendChild(option);
                        }
                    });
                }
            } catch (error) {
                console.error('Error al cargar niveles:', error);
            }
        }

        function actualizarVistaCursosBase(cursosbase) {
            const tbody = document.getElementById('cursosbase-tbody');
            tbody.innerHTML = '';
            cursosbase.forEach(curso => {
                const row = document.createElement('tr');
                const estadoBadge = curso.estado === 'activo' ? 'bg-success' : 'bg-secondary';
                row.innerHTML = `
                    <td>${curso.nombre}</td>
                    <td><span class="badge ${estadoBadge}">${curso.estado || '-'}</span></td>
                    <td>
                        <button class="btn btn-sm btn-info me-1" onclick="editarCursoBase(${curso.id}, decodeURIComponent('${encodeURIComponent(curso.nombre || '')}'), ${curso.categoria_id || 'null'})">
                            <i class="bi bi-pencil"></i>
                        </button>
                        ${curso.estado === 'activo' 
                            ? `<button class="btn btn-sm btn-warning" onclick="eliminarCursoBase(${curso.id})"><i class="bi bi-pause-circle"></i></button>`
                            : `<button class="btn btn-sm btn-success" onclick="activarCursoBase(${curso.id})"><i class="bi bi-play-circle"></i></button>`}
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        async function crearCursoBase() {
            // limpiar
            document.getElementById('cursobase-nombre').value = '';
            const select = document.getElementById('cursobase-categoria');
            select.innerHTML = '<option value="">Seleccionar categoría</option>';
            // cargar categorías activas
            try {
                const res = await apiRequest('obtener_categorias');
                if (res.success) {
                    res.data.forEach(cat => {
                        const opt = document.createElement('option');
                        opt.value = cat.id;
                        opt.textContent = cat.nombre;
                        select.appendChild(opt);
                    });
                }
            } catch (e) { console.error('Error cargando categorías', e); }
            const modal = new bootstrap.Modal(document.getElementById('crearCursoBaseModal'));
            modal.show();
        }

        async function guardarCursoBase() {
            const nombre = document.getElementById('cursobase-nombre').value.trim();
            const categoriaId = document.getElementById('cursobase-categoria').value;
            if (!nombre || !categoriaId) {
                alert('Nombre y categoría son requeridos');
                return;
            }
            try {
                const result = await apiRequest('crear_curso_base', 'POST', { nombre, categoria_id: Number(categoriaId) });
                if (result.success) {
                    alert('Curso base registrado exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('crearCursoBaseModal')).hide();
                    cargarCursosBase();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al registrar curso base:', error);
                alert('Error al registrar curso base');
            }
        }

        async function eliminarCursoBase(id) {
            if (confirm('¿Estás seguro de que deseas desactivar este curso base?')) {
                try {
                    const result = await apiRequest('eliminar_curso_base', 'POST', { id });
                    if (result.success) {
                        alert('Curso base desactivado exitosamente');
                        cargarCursosBase();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error al desactivar curso base:', error);
                    alert('Error al desactivar curso base');
                }
            }
        }

        async function activarCursoBase(id) {
            try {
                const result = await apiRequest('activar_curso_base', 'POST', { id });
                if (result.success) {
                    alert('Curso base activado exitosamente');
                    cargarCursosBase();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al activar curso base:', error);
                alert('Error al activar curso base');
            }
        }

        async function editarCursoBase(id, nombre, categoriaId) {
            try {
                // Rellenar datos
                document.getElementById('editar-cursobase-id').value = id;
                document.getElementById('editar-cursobase-nombre').value = nombre || '';
                // Cargar categorías
                const res = await apiRequest('obtener_categorias');
                const select = document.getElementById('editar-cursobase-categoria');
                select.innerHTML = '<option value="">Seleccionar categoría</option>';
                if (res.success) {
                    res.data.forEach(cat => {
                        const opt = document.createElement('option');
                        opt.value = cat.id;
                        opt.textContent = cat.nombre;
                        select.appendChild(opt);
                    });
                }
                if (categoriaId) select.value = String(categoriaId);
                const modal = new bootstrap.Modal(document.getElementById('editarCursoBaseModal'));
                modal.show();
            } catch (e) {
                console.error('Error preparando edición de curso base', e);
                alert('No se pudo preparar la edición');
            }
        }

        async function guardarEdicionCursoBase() {
            const id = document.getElementById('editar-cursobase-id').value;
            const nombre = document.getElementById('editar-cursobase-nombre').value.trim();
            const categoriaId = document.getElementById('editar-cursobase-categoria').value;
            if (!id || !nombre || !categoriaId) {
                alert('Nombre y categoría son requeridos');
                return;
            }
            try {
                const result = await apiRequest('editar_curso_base', 'POST', { id: Number(id), nombre, categoria_id: Number(categoriaId) });
                if (result.success) {
                    alert('Curso base actualizado exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('editarCursoBaseModal')).hide();
                    cargarCursosBase();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (e) {
                console.error('Error al actualizar curso base', e);
                alert('Error al actualizar curso base');
            }
        }

        function actualizarVistaCategorias(categorias) {
            const tbody = document.getElementById('categorias-tbody');
            tbody.innerHTML = '';
            
            categorias.forEach(categoria => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${categoria.nombre}</td>
                    <td><span class="badge bg-${categoria.estado === 'activo' ? 'success' : 'secondary'}">${categoria.estado}</span></td>
                    <td>
                        <button class="btn btn-sm btn-info me-1" onclick="editarCategoria(${categoria.id}, '${categoria.nombre}')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        ${categoria.estado === 'activo' 
                            ? `<button class="btn btn-sm btn-warning" onclick="desactivarCategoria(${categoria.id})"><i class=\"bi bi-pause-circle\"></i></button>`
                            : `<button class=\"btn btn-sm btn-success\" onclick=\"activarCategoria(${categoria.id})\"><i class=\"bi bi-play-circle\"></i></button>`}
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function actualizarVistaEspecialidades(especialidades) {
            const tbody = document.getElementById('especialidades-tbody');
            tbody.innerHTML = '';
            
            especialidades.forEach(especialidad => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${especialidad.nombre}</td>
                    <td><span class="badge bg-${especialidad.estado === 'activo' ? 'success' : 'secondary'}">${especialidad.estado}</span></td>
                    <td>
                        <button class="btn btn-sm btn-info me-1" onclick="editarEspecialidad(${especialidad.id}, '${especialidad.nombre}')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        ${especialidad.estado === 'activo' 
                            ? `<button class="btn btn-sm btn-warning" onclick="desactivarEspecialidad(${especialidad.id})"><i class=\"bi bi-pause-circle\"></i></button>`
                            : `<button class=\"btn btn-sm btn-success\" onclick=\"activarEspecialidad(${especialidad.id})\"><i class=\"bi bi-play-circle\"></i></button>`}
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function actualizarVistaMunicipios(municipios) {
            const tbody = document.getElementById('municipios-tbody');
            tbody.innerHTML = '';
            
            municipios.forEach(municipio => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${municipio.nombre}</td>
                    <td><span class="badge bg-${municipio.estado === 'activo' ? 'success' : 'secondary'}">${municipio.estado}</span></td>
                    <td>
                        <button class="btn btn-sm btn-info me-1" onclick="editarMunicipio(${municipio.id}, '${municipio.nombre}')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        ${municipio.estado === 'activo' 
                            ? `<button class="btn btn-sm btn-warning" onclick="desactivarMunicipio(${municipio.id})"><i class=\"bi bi-pause-circle\"></i></button>`
                            : `<button class=\"btn btn-sm btn-success\" onclick=\"activarMunicipio(${municipio.id})\"><i class=\"bi bi-play-circle\"></i></button>`}
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function actualizarVistaNiveles(niveles) {
            const tbody = document.getElementById('niveles-tbody');
            tbody.innerHTML = '';
            
            niveles.forEach(nivel => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${nivel.id}</td>
                    <td>${nivel.nombre}</td>
                    <td><span class="badge bg-${nivel.estado === 'activo' ? 'success' : 'secondary'}">${nivel.estado}</span></td>
                    <td>
                        <button class="btn btn-sm btn-info me-1" onclick="editarNivel(${nivel.id}, '${nivel.nombre}')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        ${nivel.estado === 'activo' 
                            ? `<button class="btn btn-sm btn-warning" onclick="desactivarNivel(${nivel.id})"><i class=\"bi bi-pause-circle\"></i></button>`
                            : `<button class=\"btn btn-sm btn-success\" onclick=\"activarNivel(${nivel.id})\"><i class=\"bi bi-play-circle\"></i></button>`}
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function crearCategoria() {
            document.getElementById('categoria-nombre').value = '';
            const modal = new bootstrap.Modal(document.getElementById('crearCategoriaModal'));
            modal.show();
        }

        function crearEspecialidad() {
            document.getElementById('especialidad-nombre').value = '';
            const modal = new bootstrap.Modal(document.getElementById('crearEspecialidadModal'));
            modal.show();
        }

        function crearMunicipio() {
            document.getElementById('municipio-nombre').value = '';
            const modal = new bootstrap.Modal(document.getElementById('crearMunicipioModal'));
            modal.show();
        }

        function crearNivel() {
            document.getElementById('nivel-nombre').value = '';
            const modal = new bootstrap.Modal(document.getElementById('crearNivelModal'));
            modal.show();
        }

        async function desactivarMunicipio(id) {
            if (confirm('¿Desactivar este municipio?')) {
                try {
                    const result = await apiRequest('eliminar_municipio', 'POST', { id });
                    if (result.success) {
                        alert('Municipio desactivado exitosamente');
                        cargarMunicipios();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error al desactivar municipio:', error);
                    alert('Error al desactivar municipio');
                }
            }
        }

        async function activarMunicipio(id) {
            try {
                const result = await apiRequest('activar_municipio', 'POST', { id });
                if (result.success) {
                    alert('Municipio activado exitosamente');
                    cargarMunicipios();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al activar municipio:', error);
                alert('Error al activar municipio');
            }
        }

        // Funciones de edición
        function editarCategoria(id, nombre) {
            document.getElementById('editar-categoria-id').value = id;
            document.getElementById('editar-categoria-nombre').value = nombre;
            const modal = new bootstrap.Modal(document.getElementById('editarCategoriaModal'));
            modal.show();
        }

        function editarEspecialidad(id, nombre) {
            document.getElementById('editar-especialidad-id').value = id;
            document.getElementById('editar-especialidad-nombre').value = nombre;
            const modal = new bootstrap.Modal(document.getElementById('editarEspecialidadModal'));
            modal.show();
        }

        function editarMunicipio(id, nombre) {
            document.getElementById('editar-municipio-id').value = id;
            document.getElementById('editar-municipio-nombre').value = nombre;
            const modal = new bootstrap.Modal(document.getElementById('editarMunicipioModal'));
            modal.show();
        }

        function editarNivel(id, nombre) {
            document.getElementById('editar-nivel-id').value = id;
            document.getElementById('editar-nivel-nombre').value = nombre;
            const modal = new bootstrap.Modal(document.getElementById('editarNivelModal'));
            modal.show();
        }

        // Funciones para guardar ediciones
        async function guardarEdicionCategoria() {
            const id = document.getElementById('editar-categoria-id').value;
            const nombre = document.getElementById('editar-categoria-nombre').value.trim();
            
            if (!nombre) {
                alert('El nombre de la categoría es requerido');
                return;
            }

            try {
                const result = await apiRequest('editar_categoria', 'POST', { id, nombre });
                if (result.success) {
                    alert('Categoría actualizada exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('editarCategoriaModal')).hide();
                    cargarCategorias();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al editar categoría:', error);
                alert('Error al editar categoría');
            }
        }

        async function guardarEdicionEspecialidad() {
            const id = document.getElementById('editar-especialidad-id').value;
            const nombre = document.getElementById('editar-especialidad-nombre').value.trim();
            
            if (!nombre) {
                alert('El nombre de la especialidad es requerido');
                return;
            }

            try {
                const result = await apiRequest('editar_especialidad', 'POST', { id, nombre });
                if (result.success) {
                    alert('Especialidad actualizada exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('editarEspecialidadModal')).hide();
                    cargarEspecialidades();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al editar especialidad:', error);
                alert('Error al editar especialidad');
            }
        }

        async function guardarEdicionMunicipio() {
            const id = document.getElementById('editar-municipio-id').value;
            const nombre = document.getElementById('editar-municipio-nombre').value.trim();
            
            if (!nombre) {
                alert('El nombre del municipio es requerido');
                return;
            }

            try {
                const result = await apiRequest('editar_municipio', 'POST', { id, nombre });
                if (result.success) {
                    alert('Municipio actualizado exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('editarMunicipioModal')).hide();
                    cargarMunicipios();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al editar municipio:', error);
                alert('Error al editar municipio');
            }
        }

        async function guardarEdicionNivel() {
            const id = document.getElementById('editar-nivel-id').value;
            const nombre = document.getElementById('editar-nivel-nombre').value.trim();
            
            if (!nombre) {
                alert('El nombre del nivel es requerido');
                return;
            }

            try {
                const result = await apiRequest('editar_nivel', 'POST', { id, nombre });
                if (result.success) {
                    alert('Nivel actualizado exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('editarNivelModal')).hide();
                    cargarNiveles();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al editar nivel:', error);
                alert('Error al editar nivel');
            }
        }

        // Funciones para activar elementos
        async function activarCategoria(id) {
            try {
                const result = await apiRequest('activar_categoria', 'POST', { id });
                if (result.success) {
                    alert('Categoría activada exitosamente');
                    cargarCategorias();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al activar categoría:', error);
                alert('Error al activar categoría');
            }
        }

        async function activarEspecialidad(id) {
            try {
                const result = await apiRequest('activar_especialidad', 'POST', { id });
                if (result.success) {
                    alert('Especialidad activada exitosamente');
                    cargarEspecialidades();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al activar especialidad:', error);
                alert('Error al activar especialidad');
            }
        }

        async function activarNivel(id) {
            try {
                const result = await apiRequest('activar_nivel', 'POST', { id });
                if (result.success) {
                    alert('Nivel activado exitosamente');
                    cargarNiveles();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al activar nivel:', error);
                alert('Error al activar nivel');
            }
        }

        // Funciones para desactivar elementos
        async function desactivarCategoria(id) {
            if (confirm('¿Desactivar esta categoría?')) {
                try {
                    const result = await apiRequest('eliminar_categoria', 'POST', { id });
                    if (result.success) {
                        alert('Categoría desactivada exitosamente');
                        cargarCategorias();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error al desactivar categoría:', error);
                    alert('Error al desactivar categoría');
                }
            }
        }

        async function desactivarEspecialidad(id) {
            if (confirm('¿Desactivar esta especialidad?')) {
                try {
                    const result = await apiRequest('eliminar_especialidad', 'POST', { id });
                    if (result.success) {
                        alert('Especialidad desactivada exitosamente');
                        cargarEspecialidades();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error al desactivar especialidad:', error);
                    alert('Error al desactivar especialidad');
                }
            }
        }

        async function guardarCategoria() {
            const nombre = document.getElementById('categoria-nombre').value.trim();
            if (!nombre) {
                alert('El nombre de la categoría es requerido');
                return;
            }

            try {
                const result = await apiRequest('crear_categoria', 'POST', { nombre });
                if (result.success) {
                    alert('Categoría creada exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('crearCategoriaModal')).hide();
                    cargarCategorias();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al crear categoría:', error);
                alert('Error al crear categoría');
            }
        }

        async function guardarEspecialidad() {
            const nombre = document.getElementById('especialidad-nombre').value.trim();
            if (!nombre) {
                alert('El nombre de la especialidad es requerido');
                return;
            }

            try {
                const result = await apiRequest('crear_especialidad', 'POST', { nombre });
                if (result.success) {
                    alert('Especialidad creada exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('crearEspecialidadModal')).hide();
                    cargarEspecialidades();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al crear especialidad:', error);
                alert('Error al crear especialidad');
            }
        }

        async function guardarMunicipio() {
            const nombre = document.getElementById('municipio-nombre').value.trim();
            if (!nombre) {
                alert('El nombre del municipio es requerido');
                return;
            }

            try {
                const result = await apiRequest('crear_municipio', 'POST', { nombre });
                if (result.success) {
                    alert('Municipio creado exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('crearMunicipioModal')).hide();
                    cargarMunicipios();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al crear municipio:', error);
                alert('Error al crear municipio');
            }
        }

        async function guardarNivel() {
            const nombre = document.getElementById('nivel-nombre').value.trim();
            if (!nombre) {
                alert('El nombre del nivel es requerido');
                return;
            }

            try {
                const result = await apiRequest('crear_nivel', 'POST', { nombre });
                if (result.success) {
                    alert('Nivel creado exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('crearNivelModal')).hide();
                    cargarNiveles();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al crear nivel:', error);
                alert('Error al crear nivel');
            }
        }

        async function eliminarCategoria(id) {
            if (confirm('¿Estás seguro de que quieres eliminar esta categoría?')) {
                try {
                    const result = await apiRequest('eliminar_categoria', 'POST', { id });
                    if (result.success) {
                        alert('Categoría eliminada exitosamente');
                        cargarCategorias();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error al eliminar categoría:', error);
                    alert('Error al eliminar categoría');
                }
            }
        }

        async function eliminarEspecialidad(id) {
            if (confirm('¿Estás seguro de que quieres eliminar esta especialidad?')) {
                try {
                    const result = await apiRequest('eliminar_especialidad', 'POST', { id });
                    if (result.success) {
                        alert('Especialidad eliminada exitosamente');
                        cargarEspecialidades();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error al eliminar especialidad:', error);
                    alert('Error al eliminar especialidad');
                }
            }
        }

        async function eliminarMunicipio(id) {
            if (confirm('¿Estás seguro de que quieres eliminar este municipio?')) {
                try {
                    const result = await apiRequest('eliminar_municipio', 'POST', { id });
                    if (result.success) {
                        alert('Municipio eliminado exitosamente');
                        cargarMunicipios();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error al eliminar municipio:', error);
                    alert('Error al eliminar municipio');
                }
            }
        }

        async function desactivarNivel(id) {
            if (confirm('¿Estás seguro de que quieres desactivar este nivel?')) {
                try {
                    const result = await apiRequest('desactivar_nivel', 'POST', { id });
                    if (result.success) {
                        alert('Nivel desactivado exitosamente');
                        cargarNiveles();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error al desactivar nivel:', error);
                    alert('Error al desactivar nivel');
                }
            }
        }

        // Funciones de reportes
        async function cargarReportes() {
            await cargarEstadisticasReportes();
            await generarGraficos();
        }

        async function cargarEstadisticasReportes() {
            try {
                const result = await apiRequest('obtener_estadisticas_reportes');
                if (result.success) {
                    const stats = result.estadisticas;
                    document.getElementById('total-usuarios-reporte').textContent = stats.total_usuarios || 0;
                    document.getElementById('cursos-disponibles-reporte').textContent = stats.cursos_disponibles || 0;
                    document.getElementById('inscripciones-pendientes-reporte').textContent = stats.inscripciones_pendientes || 0;
                    document.getElementById('total-docentes-reporte').textContent = stats.total_docentes || 0;
                }
            } catch (error) {
                console.error('Error al cargar estadísticas de reportes:', error);
            }
        }

        async function generarGraficos() {
            try {
                const result = await apiRequest('obtener_datos_graficos');
                if (result.success) {
                    const datos = result.datos;
                    
                    // Gráfico de usuarios
                    const ctxUsuarios = document.getElementById('usuariosChart').getContext('2d');
                    new Chart(ctxUsuarios, {
                        type: 'doughnut',
                        data: {
                            labels: ['Estudiantes', 'Docentes', 'Administradores'],
                            datasets: [{
                                data: [datos.usuarios.estudiantes, datos.usuarios.docentes, datos.usuarios.administradores],
                                backgroundColor: ['#3498db', '#e74c3c', '#2ecc71']
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });

                    // Gráfico de cursos
                    const ctxCursos = document.getElementById('cursosChart').getContext('2d');
                    new Chart(ctxCursos, {
                        type: 'bar',
                        data: {
                            labels: ['Disponibles', 'En Curso', 'Terminados'],
                            datasets: [{
                                label: 'Cursos',
                                data: [datos.cursos.disponibles, datos.cursos.en_curso, datos.cursos.terminados],
                                backgroundColor: ['#3498db', '#f39c12', '#2ecc71']
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });

                    // Gráfico de municipios
                    const ctxMunicipios = document.getElementById('municipiosChart').getContext('2d');
                    new Chart(ctxMunicipios, {
                        type: 'pie',
                        data: {
                            labels: datos.municipios.labels,
                            datasets: [{
                                data: datos.municipios.data,
                                backgroundColor: ['#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6']
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });

                    // Gráfico de tiempo
                    const ctxTiempo = document.getElementById('tiempoChart').getContext('2d');
                    new Chart(ctxTiempo, {
                        type: 'line',
                        data: {
                            labels: datos.tiempo.labels,
                            datasets: [{
                                label: 'Solicitudes',
                                data: datos.tiempo.data,
                                borderColor: '#3498db',
                                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });
                }
            } catch (error) {
                console.error('Error al generar gráficos:', error);
            }
        }

        function exportarReporte() {
            window.open('backend/exportar_reporte.php', '_blank');
        }

        // Funciones de usuarios
        function toggleCategoriaDocente() {
        const tipo = document.getElementById('usuario-tipo').value;
        const container = document.getElementById('categoria-docente-container');
        const categoria = document.getElementById('usuario-categoria');
        
        if (tipo === 'docente') {
        container.style.display = 'block';
        categoria.required = true;
        } else {
        container.style.display = 'none';
        categoria.required = false;
        categoria.value = '';
        }
        }

        // Validaciones de disponibilidad para cédula y correo en Admin
        function adminCedulaRegex() { return /^[0-9]{7,8}$/; }
        async function verificarDisponibilidadCedulaAdmin(cedula) {
            try {
                const response = await fetch(`backend/api.php?action=verificar_cedula&cedula=${encodeURIComponent(cedula)}`);
                const result = await response.json();
                const validationDiv = document.getElementById('usuario-cedula-validation');
                if (result.success) {
                    if (result.disponible) {
                        validationDiv.innerHTML = '<i class="bi bi-check-circle"></i> Cédula disponible';
                        validationDiv.className = 'validation-message valid';
                        return true;
                    } else {
                        validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Esta cédula ya está registrada';
                        validationDiv.className = 'validation-message invalid';
                        return false;
                    }
                }
            } catch (e) {
                console.error('Error al verificar cédula:', e);
            }
            return false;
        }
        async function verificarDisponibilidadCorreoAdmin(correo) {
            try {
                const response = await fetch(`backend/api.php?action=verificar_email&email=${encodeURIComponent(correo)}`);
                const result = await response.json();
                const validationDiv = document.getElementById('usuario-correo-validation');
                if (result.success) {
                    if (result.disponible) {
                        validationDiv.innerHTML = '<i class="bi bi-check-circle"></i> Correo disponible';
                        validationDiv.className = 'validation-message valid';
                        return true;
                    } else {
                        validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Este correo ya está registrado';
                        validationDiv.className = 'validation-message invalid';
                        return false;
                    }
                }
            } catch (e) {
                console.error('Error al verificar correo:', e);
            }
            return false;
        }
        async function validarCedulaAdmin() {
            const cedula = document.getElementById('usuario-cedula').value.trim();
            const validationDiv = document.getElementById('usuario-cedula-validation');
            if (!cedula) {
                validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> La cédula es requerida';
                validationDiv.className = 'validation-message invalid';
                return false;
            }
            if (!adminCedulaRegex().test(cedula)) {
                validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Formato de cédula inválido (7-8 dígitos)';
                validationDiv.className = 'validation-message invalid';
                return false;
            }
            return await verificarDisponibilidadCedulaAdmin(cedula);
        }
        async function validarCorreoAdmin() {
            const correo = document.getElementById('usuario-correo').value.trim();
            const validationDiv = document.getElementById('usuario-correo-validation');
            if (!correo) {
                validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> El correo es requerido';
                validationDiv.className = 'validation-message invalid';
                return false;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(correo)) {
                validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Formato de correo inválido';
                validationDiv.className = 'validation-message invalid';
                return false;
            }
            return await verificarDisponibilidadCorreoAdmin(correo);
        }
        async function crearUsuario() {
            const nombre = document.getElementById('usuario-nombre').value.trim();
            const apellido = document.getElementById('usuario-apellido').value.trim();
            const cedula = document.getElementById('usuario-cedula').value.trim();
            const correo = document.getElementById('usuario-correo').value.trim();
            // Validar cédula y correo (formato y disponibilidad)
            const cedulaOk = await validarCedulaAdmin();
            const correoOk = await validarCorreoAdmin();
            if (!cedulaOk || !correoOk) {
                return;
            }
            const telefono = document.getElementById('usuario-telefono').value.trim();
            const fecha_nacimiento = document.getElementById('usuario-fecha-nacimiento').value;
            const municipio = document.getElementById('usuario-municipio').value;
            const direccion = document.getElementById('usuario-direccion').value.trim();
            const tipo = document.getElementById('usuario-tipo').value;
            const categoria = document.getElementById('usuario-categoria').value;
            const contraseña = document.getElementById('usuario-contraseña').value;
            const confirmar_contraseña = document.getElementById('usuario-confirmar-contraseña').value;

            // Validaciones de campos requeridos (foto es opcional)
            if (!nombre || !apellido || !cedula || !correo || !telefono || !fecha_nacimiento || !municipio || !direccion || !tipo || !contraseña || !confirmar_contraseña) {
                alert('Por favor, complete todos los campos obligatorios. La foto es opcional.');
                return;
            }
            if (tipo === 'docente' && !categoria) {
            alert('Debe seleccionar una categoría para el docente.');
            return;
            }
            if (!/^\d+$/.test(cedula)) {
                alert('La cédula debe contener solo números.');
                return;
            }
            if (!/^\d+$/.test(telefono)) {
                alert('El teléfono debe contener solo números.');
                return;
            }
            if (contraseña !== confirmar_contraseña) {
                alert('Las contraseñas no coinciden.');
                return;
            }

            const formData = new FormData();
            formData.append('nombre', nombre);
            formData.append('apellido', apellido);
            formData.append('cedula', cedula);
            formData.append('correo', correo);
            formData.append('telefono', telefono);
            formData.append('fecha_nacimiento', fecha_nacimiento);
            formData.append('municipio', municipio);
            formData.append('direccion', direccion);
            formData.append('tipo', tipo);
            formData.append('categoria_id', categoria);
            formData.append('contraseña', contraseña);
            formData.append('confirmar_contraseña', confirmar_contraseña);
            
            const foto = document.getElementById('usuario-foto').files[0];
            if (foto) {
                formData.append('foto', foto);
            }

            try {
                const response = await fetch('backend/api.php?action=crear_usuario', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    alert('Usuario creado exitosamente');
                    bootstrap.Modal.getInstance(document.getElementById('crearUsuarioModal')).hide();
                    cargarUsuarios();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error al crear usuario:', error);
                alert('Error al crear usuario');
            }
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
                        case 'plantillas':
                            cargarPlantilla();
                            break;
                        case 'gestionar':
                            cargarGestionar();
                            break;
                        case 'reportes':
                            cargarReportes();
                            break;
                        case 'perfil':
                            cargarPerfil();
                            break;
                    }
                });
            });

            // Event listeners para vista previa en tiempo real de plantillas
            const plantillaInputs = [
                'plantilla-titulo', 'plantilla-subtitulo', 'plantilla-contenido',
                'plantilla-firma-director', 'plantilla-firma-profesor',
                'plantilla-color-principal', 'plantilla-color-secundario',
                'plantilla-fuente-titulo', 'plantilla-fuente-contenido',
                'plantilla-tamaño-titulo', 'plantilla-tamaño-contenido'
            ];

            plantillaInputs.forEach(inputId => {
                const input = document.getElementById(inputId);
                if (input) {
                    input.addEventListener('input', previsualizarPlantilla);
                    input.addEventListener('change', previsualizarPlantilla);
                }
            });

            // Event listener para el modal de crear curso
            document.getElementById('crearCursoModal').addEventListener('show.bs.modal', function() {
                cargarDatosModalCurso();
                cargarNivelesParaCurso();
                // Configurar límites de fecha según zona horaria de Miami
                const tz = 'America/New_York';
                const hoy = obtenerFechaTzYYYYMMDD(tz);
                const inputInicio = document.getElementById('fecha-inicio-curso');
                const inputFin = document.getElementById('fecha-fin-curso');
                if (inputInicio) inputInicio.min = hoy;
                if (inputFin) inputFin.min = hoy;
                inputInicio?.addEventListener('change', () => {
                    if (inputFin && inputInicio.value) {
                        inputFin.min = inputInicio.value;
                        if (inputFin.value && inputFin.value < inputInicio.value) {
                            inputFin.value = inputInicio.value;
                        }
                    }
                });
            });

            // Event listener para el modal de crear usuario
            document.getElementById('crearUsuarioModal').addEventListener('show.bs.modal', function() {
                cargarDatosModalUsuario();
            });
        });

        // Abrir modal y mostrar datos del curso
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('[data-bs-toggle="modal"][data-bs-target="#verCursoModal"][data-course-id]');
        if (!btn) return;
        const id = btn.getAttribute('data-course-id');
        const curso = (window.cursos || []).find(c => String(c.id) === String(id));
        if (!curso) return;

        document.getElementById('verCursoTitulo').textContent = curso.nombre_curso || 'Curso';
        document.getElementById('verCursoFoto').src = curso.foto_url ? (curso.foto_url.startsWith('http') ? curso.foto_url : `uploads/cursos/${curso.foto_url}`) : 'https://via.placeholder.com/300x180/e9ecef/6c757d?text=Curso';
        document.getElementById('verCursoEstado').textContent = (curso.estado || '').replace('_',' ').toUpperCase();
        document.getElementById('verCursoEstado').className = 'badge ' + (curso.estado === 'disponible' ? 'bg-success' : (curso.estado === 'en_curso' ? 'bg-info text-dark' : 'bg-secondary'));
        document.getElementById('verCursoCategoria').textContent = curso.categoria_nombre || '';
        document.getElementById('verCursoDocente').textContent = `${curso.nombre_profesor || ''} ${curso.apellido_profesor || ''}`;
        document.getElementById('verCursoCupos').textContent = `${curso.participantes_inscritos || 0}/${curso.cupo_maximo || 0}`;
        document.getElementById('verCursoCupoMinimo').textContent = curso.cupo_minimo || 0;
        document.getElementById('verCursoInicio').textContent = curso.fecha_inicio ? new Date(curso.fecha_inicio).toLocaleDateString() : '-';
        document.getElementById('verCursoFin').textContent = curso.fecha_fin ? new Date(curso.fecha_fin).toLocaleDateString() : '-';
        document.getElementById('verCursoPrecio').textContent = Number(curso.precio || 0).toLocaleString();
        document.getElementById('verCursoDias').textContent = curso.dias_clase || '-';
        document.getElementById('verCursoHora').textContent = curso.hora_clase || '-';
        document.getElementById('verCursoDuracion').textContent = curso.duracion_horas || '0';
        document.getElementById('verCursoDescripcion').textContent = curso.descripcion_adicional || '';
        document.getElementById('verCursoParticipantes').innerHTML = `<div class="text-muted">Participantes inscritos: ${curso.participantes_inscritos || 0}</div>`;

        const modal = new bootstrap.Modal(document.getElementById('verCursoModal'));
        modal.show();
    });
    </script>
</body>
</html>

