<?php
require_once 'config.php';

// Iniciar sesión
iniciarSesionSegura();

// Configurar headers para CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Obtener acción
$action = $_GET['action'] ?? '';

// Verificar autenticación para acciones que la requieren
$accionesPublicas = ['login', 'register', 'verificar_cedula', 'verificar_email'];
if (!in_array($action, $accionesPublicas)) {
    if (!isset($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No autorizado'], 401);
    }
}

// Router de acciones
switch ($action) {
    case 'login':
        login();
        break;
    case 'register':
        register();
        break;
    case 'logout':
        logout();
        break;
    case 'verificar_cedula':
        verificarCedula();
        break;
    case 'verificar_email':
        verificarEmail();
        break;
    case 'obtener_perfil':
        obtenerPerfil();
        break;
    case 'actualizar_perfil':
        actualizarPerfil();
        break;
    case 'subir_foto_perfil':
        subirFotoPerfil();
        break;
    case 'obtener_cursos':
        obtenerCursos();
        break;
    case 'crear_curso':
        crearCurso();
        break;
    case 'actualizar_curso':
        actualizarCurso();
        break;
    case 'eliminar_curso':
        eliminarCurso();
        break;
    case 'obtener_usuarios':
        obtenerUsuarios();
        break;
    case 'actualizar_rol_usuario':
        actualizarRolUsuario();
        break;
    case 'inscribirse_curso':
        inscribirseCurso();
        break;
    case 'aprobar_inscripcion':
        aprobarInscripcion();
        break;
    case 'rechazar_inscripcion':
        rechazarInscripcion();
        break;
    case 'obtener_participantes':
        obtenerParticipantes();
        break;
    case 'finalizar_curso':
        finalizarCurso();
        break;
    case 'calificar_participante':
        calificarParticipante();
        break;
    case 'generar_certificado':
        generarCertificado();
        break;
    case 'obtener_certificados':
        obtenerCertificados();
        break;
    case 'obtener_plantilla_certificado':
        obtenerPlantillaCertificado();
        break;
    case 'guardar_plantilla_certificado':
        guardarPlantillaCertificado();
        break;
    case 'obtener_categorias':
        obtenerCategorias();
        break;
    case 'crear_categoria':
        crearCategoria();
        break;
    case 'eliminar_categoria':
        eliminarCategoria();
        break;
    case 'obtener_especialidades':
        obtenerEspecialidades();
        break;
    case 'crear_especialidad':
        crearEspecialidad();
        break;
    case 'eliminar_especialidad':
        eliminarEspecialidad();
        break;
    case 'obtener_municipios':
        obtenerMunicipios();
        break;
    case 'crear_municipio':
        crearMunicipio();
        break;
    case 'eliminar_municipio':
        eliminarMunicipio();
        break;
    case 'activar_municipio':
        activarMunicipio();
        break;
    case 'obtener_niveles':
        obtenerNiveles();
        break;
    case 'crear_nivel':
        crearNivel();
        break;
    case 'desactivar_nivel':
        desactivarNivel();
        break;
    case 'activar_nivel':
        activarNivel();
        break;
    case 'editar_categoria':
        editarCategoria();
        break;
    case 'editar_especialidad':
        editarEspecialidad();
        break;
    case 'editar_municipio':
        editarMunicipio();
        break;
    case 'editar_nivel':
        editarNivel();
        break;
    case 'activar_categoria':
        activarCategoria();
        break;
    case 'activar_especialidad':
        activarEspecialidad();
        break;
    case 'crear_curso_base':
        crearCursoBase();
        break;
    case 'eliminar_curso_base':
        eliminarCursoBase();
        break;
    case 'activar_curso_base':
        activarCursoBase();
        break;
    case 'editar_curso_base':
        editarCursoBase();
        break;
    case 'crear_usuario':
        crearUsuario();
        break;
    case 'obtener_estadisticas_reportes':
        obtenerEstadisticasReportes();
        break;
    case 'obtener_datos_graficos':
        obtenerDatosGraficos();
        break;
    case 'obtener_cursos_base':
        obtenerCursosBase();
        break;
    case 'obtener_profesores':
        obtenerProfesores();
        break;
    case 'obtener_notificaciones':
        obtenerNotificaciones();
        break;
    case 'marcar_notificacion_leida':
        marcarNotificacionLeida();
        break;
    case 'obtener_estadisticas':
        obtenerEstadisticas();
        break;
    case 'iniciar_sesion_rol':
        iniciarSesionRol();
        break;
    case 'obtener_usuarios':
        obtenerUsuarios();
        break;
    case 'obtener_usuario':
        obtenerUsuario();
        break;
    case 'editar_usuario':
        editarUsuario();
        break;
    case 'desactivar_usuario':
        desactivarUsuario();
        break;
    case 'activar_usuario':
        activarUsuario();
        break;
    case 'actualizar_rol_usuario':
        actualizarRolUsuario();
        break;
    case 'obtener_inscripciones':
        obtenerInscripciones();
        break;
    case 'aprobar_inscripcion':
        aprobarInscripcion();
        break;
    case 'rechazar_inscripcion':
        rechazarInscripcion();
        break;
    case 'obtener_certificados':
        obtenerCertificados();
        break;
    case 'obtener_participantes':
        obtenerParticipantes();
        break;
    case 'finalizar_curso':
        finalizarCurso();
        break;
    case 'calificar_participante':
        calificarParticipante();
        break;
    default:
        enviarRespuesta(['success' => false, 'message' => 'Acción no válida: ' . $action], 400);
}

// Función de login
function login() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $cedula = limpiarDatos($data['cedula'] ?? '');
    $contraseña = $data['contraseña'] ?? '';
    
    if (empty($cedula) || empty($contraseña)) {
        enviarRespuesta(['success' => false, 'message' => 'Cédula y contraseña son requeridos']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión a la base de datos']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE cedula = ? AND estado = 'activo'");
        $stmt->execute([$cedula]);
        $usuario = $stmt->fetch();
        
        if (!$usuario || !password_verify($contraseña, $usuario['contraseña'])) {
            enviarRespuesta(['success' => false, 'message' => 'Cédula o contraseña incorrectos']);
        }
        
        // Obtener roles del usuario
        $roles = obtenerRolesUsuario($usuario['id']);
        $rolPrincipal = obtenerRolPrincipal($usuario['id']);
        $tieneMultiplesRoles = tieneMultiplesRoles($usuario['id']);
        
        // Guardar en sesión
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['cedula'] = $usuario['cedula'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['apellido'] = $usuario['apellido'];
        $_SESSION['roles'] = $roles;
        $_SESSION['rol_principal'] = $rolPrincipal;
        $_SESSION['tiene_multiples_roles'] = $tieneMultiplesRoles;
        
        // Registrar sesión
        registrarSesion($usuario['id'], $rolPrincipal);
        
        enviarRespuesta([
            'success' => true,
            'message' => 'Login exitoso',
            'usuario' => [
                'id' => $usuario['id'],
                'cedula' => $usuario['cedula'],
                'nombre' => $usuario['nombre'],
                'apellido' => $usuario['apellido'],
                'correo' => $usuario['correo'],
                'rol' => $rolPrincipal,
                'roles' => $roles,
                'tiene_multiples_roles' => $tieneMultiplesRoles
            ]
        ]);
        
    } catch (PDOException $e) {
        error_log("Error en login: " . $e->getMessage());
        enviarRespuesta(['success' => false, 'message' => 'Error interno del servidor']);
    }
}

// Función de registro
function register() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validar datos requeridos
    $cedula = limpiarDatos($data['cedula'] ?? '');
    $nombre = limpiarDatos($data['nombre'] ?? '');
    $apellido = limpiarDatos($data['apellido'] ?? '');
    $contraseña = $data['contraseña'] ?? '';
    $correo = limpiarDatos($data['correo'] ?? '');
    $telefono = limpiarDatos($data['telefono'] ?? '');
    $direccion = limpiarDatos($data['direccion'] ?? '');
    $municipio = limpiarDatos($data['municipio'] ?? '');
    $fechaNacimiento = $data['fecha_nacimiento'] ?? '';
    
    // Validaciones
    if (empty($cedula) || empty($nombre) || empty($apellido) || empty($contraseña) || empty($correo)) {
        enviarRespuesta(['success' => false, 'message' => 'Todos los campos obligatorios deben ser completados']);
    }
    
    if (!validarCedula($cedula)) {
        enviarRespuesta(['success' => false, 'message' => 'Cédula no válida']);
    }
    
    if (!validarEmail($correo)) {
        enviarRespuesta(['success' => false, 'message' => 'Correo electrónico no válido']);
    }
    
    if (strlen($contraseña) < PASSWORD_MIN_LENGTH) {
        enviarRespuesta(['success' => false, 'message' => 'La contraseña debe tener al menos ' . PASSWORD_MIN_LENGTH . ' caracteres']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión a la base de datos']);
    }
    
    // Obtener ID del municipio
    $stmt = $pdo->prepare("SELECT id FROM municipios WHERE nombre = ? AND estado = 'activo'");
    $stmt->execute([$municipio]);
    $municipioData = $stmt->fetch();
    
    if (!$municipioData) {
        enviarRespuesta(['success' => false, 'message' => 'Municipio no válido']);
    }
    
    $municipio_id = $municipioData['id'];
    
    try {
        $pdo->beginTransaction();
        
        // Verificar si la cédula ya existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE cedula = ?");
        $stmt->execute([$cedula]);
        if ($stmt->fetch()) {
            enviarRespuesta(['success' => false, 'message' => 'La cédula ya está registrada']);
        }
        
        // Verificar si el correo ya existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        if ($stmt->fetch()) {
            enviarRespuesta(['success' => false, 'message' => 'El correo electrónico ya está registrado']);
        }
        
        // Crear usuario
        $contraseñaHash = password_hash($contraseña, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios (cedula, nombre, apellido, contraseña, correo, telefono, direccion, municipio_id, fecha_nacimiento) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$cedula, $nombre, $apellido, $contraseñaHash, $correo, $telefono, $direccion, $municipio_id, $fechaNacimiento]);
        $usuarioId = $pdo->lastInsertId();
        
        // Crear estudiante
        $stmt = $pdo->prepare("INSERT INTO estudiantes (usuario_id) VALUES (?)");
        $stmt->execute([$usuarioId]);
        
        $pdo->commit();
        
        // Crear notificación de bienvenida
        crearNotificacion($usuarioId, '¡Bienvenido!', 'Tu cuenta ha sido creada exitosamente. Ya puedes inscribirte en los cursos disponibles.', 'success');
        
        enviarRespuesta([
            'success' => true,
            'message' => 'Usuario registrado exitosamente',
            'usuario_id' => $usuarioId
        ]);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error en registro: " . $e->getMessage());
        enviarRespuesta(['success' => false, 'message' => 'Error al registrar usuario']);
    }
}

// Función de logout
function logout() {
    if (isset($_SESSION['usuario_id'])) {
        // Finalizar sesión en la base de datos
        finalizarSesion($_SESSION['usuario_id']);
        
        // Destruir sesión
        session_destroy();
    }
    
    enviarRespuesta(['success' => true, 'message' => 'Sesión cerrada exitosamente']);
}

// Función para verificar cédula
function verificarCedula() {
    $cedula = limpiarDatos($_GET['cedula'] ?? '');
    
    if (empty($cedula)) {
        enviarRespuesta(['success' => false, 'message' => 'Cédula requerida']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE cedula = ?");
        $stmt->execute([$cedula]);
        $existe = $stmt->fetch();
        
        enviarRespuesta([
            'success' => true,
            'disponible' => !$existe
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al verificar cédula']);
    }
}

// Función para verificar email
function verificarEmail() {
    $email = limpiarDatos($_GET['email'] ?? '');
    
    if (empty($email)) {
        enviarRespuesta(['success' => false, 'message' => 'Email requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $stmt->execute([$email]);
        $existe = $stmt->fetch();
        
        enviarRespuesta([
            'success' => true,
            'disponible' => !$existe
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al verificar email']);
    }
}

// Función para obtener perfil
function obtenerPerfil() {
    $usuarioId = $_SESSION['usuario_id'];
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT u.*, m.nombre AS municipio FROM usuarios u LEFT JOIN municipios m ON u.municipio_id = m.id WHERE u.id = ?");
        $stmt->execute([$usuarioId]);
        $usuario = $stmt->fetch();
        
        if (!$usuario) {
            enviarRespuesta(['success' => false, 'message' => 'Usuario no encontrado']);
        }
        
        // Obtener información adicional según el rol
        $roles = obtenerRolesUsuario($usuarioId);
        $infoAdicional = [];
        
        if (in_array('docente', $roles)) {
            $stmt = $pdo->prepare("SELECT especialidades, experiencia FROM empleados WHERE usuario_id = ? AND tipo = 'docente'");
            $stmt->execute([$usuarioId]);
            $docente = $stmt->fetch();
            if ($docente) {
                $infoAdicional['especialidades'] = json_decode($docente['especialidades'], true);
                $infoAdicional['experiencia'] = $docente['experiencia'];
            }
        }
        
        enviarRespuesta([
            'success' => true,
            'usuario' => $usuario,
            'roles' => $roles,
            'info_adicional' => $infoAdicional
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener perfil']);
    }
}

// Función para actualizar perfil
function actualizarPerfil() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    $usuarioId = $_SESSION['usuario_id'];
    $data = json_decode(file_get_contents('php://input'), true);
    
    $nombre = limpiarDatos($data['nombre'] ?? '');
    $apellido = limpiarDatos($data['apellido'] ?? '');
    $correo = limpiarDatos($data['correo'] ?? '');
    $telefono = limpiarDatos($data['telefono'] ?? '');
    $direccion = limpiarDatos($data['direccion'] ?? '');
    $municipio = limpiarDatos($data['municipio'] ?? '');
    
    if (!validarEmail($correo)) {
        enviarRespuesta(['success' => false, 'message' => 'Correo electrónico no válido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    // Obtener ID del municipio
    $stmt = $pdo->prepare("SELECT id FROM municipios WHERE nombre = ? AND estado = 'activo'");
    $stmt->execute([$municipio]);
    $municipioData = $stmt->fetch();
    
    if (!$municipioData) {
        enviarRespuesta(['success' => false, 'message' => 'Municipio no válido']);
    }
    
    $municipio_id = $municipioData['id'];
    
    try {
        // Verificar si el correo ya existe en otro usuario
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
        $stmt->execute([$correo, $usuarioId]);
        if ($stmt->fetch()) {
            enviarRespuesta(['success' => false, 'message' => 'El correo electrónico ya está en uso']);
        }
        
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, apellido = ?, correo = ?, telefono = ?, direccion = ?, municipio_id = ? WHERE id = ?");
        $stmt->execute([$nombre, $apellido, $correo, $telefono, $direccion, $municipio_id, $usuarioId]);
        
        // Actualizar datos de sesión
        $_SESSION['nombre'] = $nombre;
        $_SESSION['apellido'] = $apellido;
        
        enviarRespuesta(['success' => true, 'message' => 'Perfil actualizado exitosamente']);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al actualizar perfil']);
    }
}

// Función para subir foto de perfil
function subirFotoPerfil() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    $usuarioId = $_SESSION['usuario_id'];
    
    if (!isset($_FILES['foto_perfil'])) {
        enviarRespuesta(['success' => false, 'message' => 'No se subió ningún archivo']);
    }
    
    $resultado = subirArchivo($_FILES['foto_perfil'], FOTOS_PERFIL_PATH);
    
    if (!$resultado['success']) {
        enviarRespuesta(['success' => false, 'message' => $resultado['message']]);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Eliminar foto anterior si existe
        $stmt = $pdo->prepare("SELECT foto_perfil FROM usuarios WHERE id = ?");
        $stmt->execute([$usuarioId]);
        $usuario = $stmt->fetch();
        
        if ($usuario['foto_perfil'] && file_exists($usuario['foto_perfil'])) {
            eliminarArchivo($usuario['foto_perfil']);
        }
        
        // Actualizar en base de datos
        $stmt = $pdo->prepare("UPDATE usuarios SET foto_perfil = ? WHERE id = ?");
        $stmt->execute([$resultado['path'], $usuarioId]);
        
        enviarRespuesta([
            'success' => true,
            'message' => 'Foto de perfil actualizada exitosamente',
            'foto_perfil' => $resultado['path']
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al actualizar foto de perfil']);
    }
}

// Función para obtener cursos
function obtenerCursos() {
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $query = "
            SELECT 
                cp.*,
                cb.nombre as nombre_curso,
                cb.descripcion,
                cat.nombre AS categoria_nombre,
                u.nombre as nombre_profesor,
                u.apellido as apellido_profesor,
                COUNT(i.id) as participantes_inscritos
            FROM curso_promocion cp
            JOIN curso_base cb ON cp.curso_base_id = cb.id
            LEFT JOIN categorias cat ON cb.categoria_id = cat.id
            JOIN empleados e ON cp.profesor_id = e.id
            JOIN usuarios u ON e.usuario_id = u.id
            LEFT JOIN inscripciones i ON cp.id = i.curso_promocion_id AND i.estado IN ('aprobado', 'en_curso', 'completado')
            GROUP BY cp.id
            ORDER BY cp.fecha_creacion DESC
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $cursos = $stmt->fetchAll();
        
        enviarRespuesta([
            'success' => true,
            'data' => $cursos
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener cursos']);
    }
}

// Función para crear curso
function crearCurso() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    // Verificar permisos de administrador
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para crear cursos'], 403);
    }

    // Recibir multipart/form-data
    $cursoBaseId = $_POST['curso_base_id'] ?? '';
    $profesorId = $_POST['profesor_id'] ?? '';
    $categoriaId = $_POST['categoria_id'] ?? '';
    $fechaInicio = $_POST['fecha_inicio'] ?? '';
    $fechaFin = $_POST['fecha_fin'] ?? '';
    $diasClase = $_POST['dias_clase'] ?? '';
    $horaClase = $_POST['hora_clase'] ?? '';
    $precio = $_POST['precio'] ?? '';
    $cupoMaximo = $_POST['cupo_maximo'] ?? 20;
    $cupoMinimo = $_POST['cupo_minimo'] ?? 0;
    $duracionHoras = $_POST['duracion_horas'] ?? 0;
    $descripcionAdicional = $_POST['descripcion_adicional'] ?? '';
    $nivelId = $_POST['nivel_id'] ?? null;

    if (empty($cursoBaseId) || empty($profesorId) || empty($categoriaId) || empty($fechaInicio) || empty($fechaFin) || empty($diasClase) || empty($horaClase) || empty($precio)) {
        enviarRespuesta(['success' => false, 'message' => 'Todos los campos obligatorios deben ser completados']);
    }

    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }

    try {
        $pdo->beginTransaction();

        // Nota: no actualizamos curso_base aquí para evitar conflictos de esquema

        // Insertar curso promoción (agrega cupo_minimo, duracion_horas, nivel_id y foto opcional)
        $stmt = $pdo->prepare("INSERT INTO curso_promocion (curso_base_id, profesor_id, fecha_inicio, fecha_fin, dias_clase, hora_clase, precio, cupo_maximo, cupo_minimo, duracion_horas, descripcion_adicional, foto_url, nivel_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $fotoUrl = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $uploadBase = defined('CURSOS_FOTOS_PATH') ? CURSOS_FOTOS_PATH : (defined('FOTOS_PERFIL_PATH') ? FOTOS_PERFIL_PATH : __DIR__ . '/uploads/');
            if (!is_dir($uploadBase)) {
                @mkdir($uploadBase, 0775, true);
            }
            $resultado = subirArchivo($_FILES['foto'], $uploadBase);
            if ($resultado['success']) {
                $fotoUrl = $resultado['filename'] ?? $resultado['path'] ?? null;
            }
        }

        $stmt->execute([
            $cursoBaseId,
            $profesorId,
            $fechaInicio,
            $fechaFin,
            $diasClase,
            $horaClase,
            $precio,
            $cupoMaximo,
            $cupoMinimo,
            $duracionHoras,
            $descripcionAdicional,
            $fotoUrl,
            $nivelId
        ]);

        $cursoId = $pdo->lastInsertId();

        // Notificar profesor
        $stmt = $pdo->prepare("SELECT usuario_id FROM empleados WHERE id = ?");
        $stmt->execute([$profesorId]);
        $profesor = $stmt->fetch();
        if ($profesor) {
            crearNotificacion($profesor['usuario_id'], 'Nuevo Curso Asignado', 'Se te ha asignado un nuevo curso para impartir.', 'info');
        }

        $pdo->commit();
        enviarRespuesta(['success' => true, 'message' => 'Curso creado exitosamente', 'curso_id' => $cursoId]);
    } catch (PDOException $e) {
        if ($pdo) $pdo->rollBack();
        error_log('Error crear_curso: ' . $e->getMessage());
        enviarRespuesta(['success' => false, 'message' => 'Error al crear curso: ' . $e->getMessage()]);
    }
}

// Función para inscribirse en curso
function inscribirseCurso() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    $usuarioId = $_SESSION['usuario_id'];
    $data = json_decode(file_get_contents('php://input'), true);
    
    $cursoPromocionId = $data['curso_promocion_id'] ?? '';
    $comprobantePago = $data['comprobante_pago'] ?? '';
    $numeroReferencia = $data['numero_referencia'] ?? '';
    
    if (empty($cursoPromocionId) || empty($comprobantePago) || empty($numeroReferencia)) {
        enviarRespuesta(['success' => false, 'message' => 'Todos los campos son requeridos']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Verificar que el usuario es estudiante
        $stmt = $pdo->prepare("SELECT id FROM estudiantes WHERE usuario_id = ? AND estado = 'activo'");
        $stmt->execute([$usuarioId]);
        $estudiante = $stmt->fetch();
        
        if (!$estudiante) {
            enviarRespuesta(['success' => false, 'message' => 'Solo los estudiantes pueden inscribirse en cursos']);
        }
        
        $estudianteId = $estudiante['id'];
        
        // Verificar que no esté ya inscrito
        $stmt = $pdo->prepare("SELECT id FROM inscripciones WHERE estudiante_id = ? AND curso_promocion_id = ?");
        $stmt->execute([$estudianteId, $cursoPromocionId]);
        if ($stmt->fetch()) {
            enviarRespuesta(['success' => false, 'message' => 'Ya estás inscrito en este curso']);
        }
        
        // Crear inscripción
        $stmt = $pdo->prepare("INSERT INTO inscripciones (estudiante_id, curso_promocion_id, comprobante_pago, numero_referencia) VALUES (?, ?, ?, ?)");
        $stmt->execute([$estudianteId, $cursoPromocionId, $comprobantePago, $numeroReferencia]);
        
        // Crear notificación para administradores
        $stmt = $pdo->prepare("SELECT usuario_id FROM empleados WHERE tipo = 'administrador' AND estado = 'activo'");
        $stmt->execute();
        $administradores = $stmt->fetchAll();
        
        foreach ($administradores as $admin) {
            crearNotificacion($admin['usuario_id'], 'Nueva Inscripción', 'Un estudiante se ha inscrito en un curso y requiere aprobación.', 'info');
        }
        
        enviarRespuesta(['success' => true, 'message' => 'Inscripción realizada exitosamente. Espera la aprobación del administrador.']);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al inscribirse en el curso']);
    }
}

// Función para obtener estadísticas
function obtenerEstadisticas() {
    $usuarioId = $_SESSION['usuario_id'];
    $roles = obtenerRolesUsuario($usuarioId);
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $estadisticas = [];
        
        if (in_array('administrador', $roles)) {
            // Estadísticas de administrador
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE estado = 'activo'");
            $stmt->execute();
            $estadisticas['total_usuarios'] = $stmt->fetchColumn();
            
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM curso_promocion WHERE estado = 'disponible'");
            $stmt->execute();
            $estadisticas['cursos_disponibles'] = $stmt->fetchColumn();
            
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones WHERE estado = 'pendiente'");
            $stmt->execute();
            $estadisticas['inscripciones_pendientes'] = $stmt->fetchColumn();
            
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM empleados WHERE tipo = 'docente' AND estado = 'activo'");
            $stmt->execute();
            $estadisticas['total_docentes'] = $stmt->fetchColumn();
            
        } elseif (in_array('docente', $roles)) {
            // Estadísticas de docente
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM curso_promocion cp JOIN empleados e ON cp.profesor_id = e.id WHERE e.usuario_id = ? AND cp.estado IN ('disponible', 'en_curso')");
            $stmt->execute([$usuarioId]);
            $estadisticas['cursos_activos'] = $stmt->fetchColumn();
            
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones p JOIN curso_promocion cp ON p.curso_promocion_id = cp.id JOIN empleados e ON cp.profesor_id = e.id WHERE e.usuario_id = ? AND p.estado IN ('aprobado', 'en_curso')");
            $stmt->execute([$usuarioId]);
            $estadisticas['total_estudiantes'] = $stmt->fetchColumn();
            
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones p JOIN curso_promocion cp ON p.curso_promocion_id = cp.id JOIN empleados e ON cp.profesor_id = e.id WHERE e.usuario_id = ? AND p.estado = 'pendiente'");
            $stmt->execute([$usuarioId]);
            $estadisticas['calificaciones_pendientes'] = $stmt->fetchColumn();
            
        } elseif (in_array('estudiante', $roles)) {
            // Estadísticas de estudiante
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones p JOIN estudiantes e ON p.estudiante_id = e.id WHERE e.usuario_id = ?");
            $stmt->execute([$usuarioId]);
            $estadisticas['cursos_inscritos'] = $stmt->fetchColumn();
            
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones p JOIN estudiantes e ON p.estudiante_id = e.id WHERE e.usuario_id = ? AND p.estado = 'completado'");
            $stmt->execute([$usuarioId]);
            $estadisticas['cursos_completados'] = $stmt->fetchColumn();
            
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones p JOIN estudiantes e ON p.estudiante_id = e.id WHERE e.usuario_id = ? AND p.estado = 'en_curso'");
            $stmt->execute([$usuarioId]);
            $estadisticas['cursos_progreso'] = $stmt->fetchColumn();
            
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM certificados c JOIN inscripciones p ON c.inscripcion_id = p.id JOIN estudiantes e ON p.estudiante_id = e.id WHERE e.usuario_id = ?");
            $stmt->execute([$usuarioId]);
            $estadisticas['total_certificados'] = $stmt->fetchColumn();
        }
        
        enviarRespuesta([
            'success' => true,
            'estadisticas' => $estadisticas
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener estadísticas']);
    }
}

// Función para registrar sesión
function registrarSesion($usuarioId, $rolActivo) {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        // Finalizar sesiones anteriores
        $stmt = $pdo->prepare("UPDATE sesiones_usuario SET activa = FALSE, fecha_fin = NOW() WHERE usuario_id = ? AND activa = TRUE");
        $stmt->execute([$usuarioId]);
        
        // Crear nueva sesión
        $stmt = $pdo->prepare("INSERT INTO sesiones_usuario (usuario_id, rol_activo, ip_address, user_agent) VALUES (?, ?, ?, ?)");
        $stmt->execute([$usuarioId, $rolActivo, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);
        
        return true;
    } catch (PDOException $e) {
        error_log("Error al registrar sesión: " . $e->getMessage());
        return false;
    }
}

// Función para finalizar sesión
function finalizarSesion($usuarioId) {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("UPDATE sesiones_usuario SET activa = FALSE, fecha_fin = NOW() WHERE usuario_id = ? AND activa = TRUE");
        return $stmt->execute([$usuarioId]);
    } catch (PDOException $e) {
        error_log("Error al finalizar sesión: " . $e->getMessage());
        return false;
    }
}

// Función para obtener notificaciones
function obtenerNotificaciones() {
    $usuarioId = $_SESSION['usuario_id'];
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM notificaciones WHERE usuario_id = ? ORDER BY fecha_creacion DESC LIMIT 50");
        $stmt->execute([$usuarioId]);
        $notificaciones = $stmt->fetchAll();
        
        enviarRespuesta([
            'success' => true,
            'data' => $notificaciones
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener notificaciones']);
    }
}

// Función para marcar notificación como leída
function marcarNotificacionLeida() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    $usuarioId = $_SESSION['usuario_id'];
    $data = json_decode(file_get_contents('php://input'), true);
    $notificacionId = $data['notificacion_id'] ?? '';
    
    if (empty($notificacionId)) {
        enviarRespuesta(['success' => false, 'message' => 'ID de notificación requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE notificaciones SET leida = TRUE, fecha_lectura = NOW() WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$notificacionId, $usuarioId]);
        
        enviarRespuesta(['success' => true, 'message' => 'Notificación marcada como leída']);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al marcar notificación']);
    }
}

// Función para obtener usuarios
function obtenerUsuarios() {
    // Verificar permisos de administrador
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para ver usuarios'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $estado = $_GET['estado'] ?? 'todos';

        $where = '1=1';
        $params = [];
        if ($estado === 'activo' || $estado === 'inactivo') {
            $where = 'u.estado = :estado';
            $params[':estado'] = $estado;
        }

        $query = "
            SELECT 
                u.*,
                m.nombre AS municipio,
                CASE 
                    WHEN EXISTS(SELECT 1 FROM empleados e WHERE e.usuario_id = u.id AND e.tipo = 'administrador' AND e.estado = 'activo') THEN 'administrador'
                    WHEN EXISTS(SELECT 1 FROM empleados e WHERE e.usuario_id = u.id AND e.tipo = 'docente' AND e.estado = 'activo') THEN 'docente'
                    WHEN EXISTS(SELECT 1 FROM estudiantes s WHERE s.usuario_id = u.id AND s.estado = 'activo') THEN 'estudiante'
                    ELSE 'sin_rol'
                END as rol
            FROM usuarios u
            LEFT JOIN municipios m ON u.municipio_id = m.id
            WHERE $where
            ORDER BY u.fecha_registro DESC
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $usuarios = $stmt->fetchAll();
        
        enviarRespuesta([
            'success' => true,
            'data' => $usuarios
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener usuarios']);
    }
}

// Función para actualizar rol de usuario
function actualizarRolUsuario() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    // Verificar permisos de administrador
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para modificar roles'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $usuarioId = $data['usuario_id'] ?? '';
    $nuevoRol = $data['rol'] ?? '';
    
    if (empty($usuarioId) || empty($nuevoRol)) {
        enviarRespuesta(['success' => false, 'message' => 'Usuario ID y rol son requeridos']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $pdo->beginTransaction();
        
        // Eliminar roles actuales
        $stmt = $pdo->prepare("DELETE FROM empleados WHERE usuario_id = ?");
        $stmt->execute([$usuarioId]);
        
        $stmt = $pdo->prepare("DELETE FROM estudiantes WHERE usuario_id = ?");
        $stmt->execute([$usuarioId]);
        
        // Agregar nuevo rol
        if ($nuevoRol === 'administrador') {
            $stmt = $pdo->prepare("INSERT INTO empleados (usuario_id, tipo, especialidades, experiencia, fecha_contratacion) VALUES (?, 'administrador', '[\"administracion\"]', 'Administrador del sistema', NOW())");
            $stmt->execute([$usuarioId]);
        } elseif ($nuevoRol === 'docente') {
            $stmt = $pdo->prepare("INSERT INTO empleados (usuario_id, tipo, especialidades, experiencia, fecha_contratacion) VALUES (?, 'docente', '[]', '', NOW())");
            $stmt->execute([$usuarioId]);
        } elseif ($nuevoRol === 'estudiante') {
            $stmt = $pdo->prepare("INSERT INTO estudiantes (usuario_id) VALUES (?)");
            $stmt->execute([$usuarioId]);
        } elseif ($nuevoRol === 'ambos') {
            // Agregar como docente
            $stmt = $pdo->prepare("INSERT INTO empleados (usuario_id, tipo, especialidades, experiencia, fecha_contratacion) VALUES (?, 'docente', '[]', '', NOW())");
            $stmt->execute([$usuarioId]);
            
            // Agregar como estudiante
            $stmt = $pdo->prepare("INSERT INTO estudiantes (usuario_id) VALUES (?)");
            $stmt->execute([$usuarioId]);
        }
        
        $pdo->commit();
        
        enviarRespuesta(['success' => true, 'message' => 'Rol actualizado exitosamente']);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        enviarRespuesta(['success' => false, 'message' => 'Error al actualizar rol']);
    }
}

// Función para obtener inscripciones
function obtenerInscripciones() {
    // Verificar permisos de administrador
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para ver inscripciones'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $query = "
            SELECT 
                p.*,
                u.nombre as nombre_estudiante,
                u.apellido as apellido_estudiante,
                cb.nombre as nombre_curso
            FROM inscripciones p
            JOIN estudiantes e ON p.estudiante_id = e.id
            JOIN usuarios u ON e.usuario_id = u.id
            JOIN curso_promocion cp ON p.curso_promocion_id = cp.id
            JOIN curso_base cb ON cp.curso_base_id = cb.id
            ORDER BY p.fecha_inscripcion DESC
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $inscripciones = $stmt->fetchAll();
        
        enviarRespuesta([
            'success' => true,
            'data' => $inscripciones
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener inscripciones']);
    }
}

// Función para aprobar inscripción
function aprobarInscripcion() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    // Verificar permisos de administrador
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para aprobar inscripciones'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $inscripcionId = $data['inscripcion_id'] ?? '';
    
    if (empty($inscripcionId)) {
        enviarRespuesta(['success' => false, 'message' => 'ID de inscripción requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE inscripciones SET estado = 'aprobado' WHERE id = ?");
        $stmt->execute([$inscripcionId]);
        
        // Crear notificación para el estudiante
        $stmt = $pdo->prepare("
            SELECT u.id as usuario_id 
            FROM inscripciones p 
            JOIN estudiantes e ON p.estudiante_id = e.id 
            JOIN usuarios u ON e.usuario_id = u.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$inscripcionId]);
        $estudiante = $stmt->fetch();
        
        if ($estudiante) {
            crearNotificacion($estudiante['usuario_id'], 'Inscripción Aprobada', 'Tu inscripción al curso ha sido aprobada. ¡Bienvenido!', 'success');
        }
        
        enviarRespuesta(['success' => true, 'message' => 'Inscripción aprobada exitosamente']);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al aprobar inscripción']);
    }
}

// Función para rechazar inscripción
function rechazarInscripcion() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    // Verificar permisos de administrador
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para rechazar inscripciones'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $inscripcionId = $data['inscripcion_id'] ?? '';
    
    if (empty($inscripcionId)) {
        enviarRespuesta(['success' => false, 'message' => 'ID de inscripción requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Obtener información antes de eliminar
        $stmt = $pdo->prepare("
            SELECT cp.id as curso_id, u.id as usuario_id 
            FROM inscripciones p 
            JOIN estudiantes e ON p.estudiante_id = e.id 
            JOIN usuarios u ON e.usuario_id = u.id 
            JOIN curso_promocion cp ON p.curso_promocion_id = cp.id
            WHERE p.id = ?
        ");
        $stmt->execute([$inscripcionId]);
        $info = $stmt->fetch();
        
        // Eliminar inscripción
        $stmt = $pdo->prepare("DELETE FROM inscripciones WHERE id = ?");
        $stmt->execute([$inscripcionId]);
        
        // Restaurar cupo disponible
        // cupo_disponible eliminado: el cupo se calcula en vista
        
        // Crear notificación para el estudiante
        if ($info) {
            crearNotificacion($info['usuario_id'], 'Inscripción Rechazada', 'Tu inscripción al curso ha sido rechazada. Contacta al administrador para más información.', 'error');
        }
        
        enviarRespuesta(['success' => true, 'message' => 'Inscripción rechazada exitosamente']);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al rechazar inscripción']);
    }
}

// Función para obtener certificados
function obtenerCertificados() {
    // Verificar permisos de administrador
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para ver certificados'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $query = "
            SELECT 
                c.*,
                u.nombre as nombre_estudiante,
                u.apellido as apellido_estudiante,
                cb.nombre as nombre_curso
            FROM certificados c
            JOIN inscripciones p ON c.inscripcion_id = p.id
            JOIN estudiantes e ON p.estudiante_id = e.id
            JOIN usuarios u ON e.usuario_id = u.id
            JOIN curso_promocion cp ON p.curso_promocion_id = cp.id
            JOIN curso_base cb ON cp.curso_base_id = cb.id
            ORDER BY c.fecha_emision DESC
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $certificados = $stmt->fetchAll();
        
        enviarRespuesta([
            'success' => true,
            'data' => $certificados
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener certificados']);
    }
}

// Función para obtener participantes (para docentes)
function obtenerParticipantes() {
    $usuarioId = $_SESSION['usuario_id'];
    
    // Verificar permisos de docente
    if (!esDocente($usuarioId)) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para ver participantes'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $query = "
            SELECT 
                p.*,
                u.nombre as nombre_estudiante,
                u.apellido as apellido_estudiante,
                cb.nombre as nombre_curso,
                cp.fecha_inicio,
                cp.fecha_fin
            FROM inscripciones p
            JOIN estudiantes e ON p.estudiante_id = e.id
            JOIN usuarios u ON e.usuario_id = u.id
            JOIN curso_promocion cp ON p.curso_promocion_id = cp.id
            JOIN curso_base cb ON cp.curso_base_id = cb.id
            JOIN empleados emp ON cp.profesor_id = emp.id
            WHERE emp.usuario_id = ?
            ORDER BY p.fecha_inscripcion DESC
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute([$usuarioId]);
        $participantes = $stmt->fetchAll();
        
        enviarRespuesta([
            'success' => true,
            'data' => $participantes
        ]);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener participantes']);
    }
}

// Función para finalizar curso
function finalizarCurso() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    $usuarioId = $_SESSION['usuario_id'];
    $data = json_decode(file_get_contents('php://input'), true);
    $cursoId = $data['curso_id'] ?? '';
    
    if (empty($cursoId)) {
        enviarRespuesta(['success' => false, 'message' => 'ID de curso requerido']);
    }
    
    // Verificar permisos de docente
    if (!esDocente($usuarioId)) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para finalizar cursos'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Verificar que el curso pertenece al docente
        $stmt = $pdo->prepare("
            SELECT cp.id 
            FROM curso_promocion cp 
            JOIN empleados e ON cp.profesor_id = e.id 
            WHERE cp.id = ? AND e.usuario_id = ?
        ");
        $stmt->execute([$cursoId, $usuarioId]);
        
        if (!$stmt->fetch()) {
            enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para finalizar este curso']);
        }
        
        // Finalizar curso
        $stmt = $pdo->prepare("UPDATE curso_promocion SET estado = 'terminado' WHERE id = ?");
        $stmt->execute([$cursoId]);
        
        // Crear notificaciones para estudiantes
        $stmt = $pdo->prepare("
            SELECT u.id as usuario_id 
            FROM inscripciones p 
            JOIN estudiantes e ON p.estudiante_id = e.id 
            JOIN usuarios u ON e.usuario_id = u.id 
            WHERE p.curso_promocion_id = ? AND p.estado = 'en_curso'
        ");
        $stmt->execute([$cursoId]);
        $estudiantes = $stmt->fetchAll();
        
        foreach ($estudiantes as $estudiante) {
            crearNotificacion($estudiante['usuario_id'], 'Curso Finalizado', 'El curso ha sido finalizado. Espera tu calificación.', 'info');
        }
        
        enviarRespuesta(['success' => true, 'message' => 'Curso finalizado exitosamente']);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al finalizar curso']);
    }
}

// Función para calificar participante
function calificarParticipante() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    $usuarioId = $_SESSION['usuario_id'];
    $data = json_decode(file_get_contents('php://input'), true);
    
    $participanteId = $data['participante_id'] ?? '';
    $calificacion = $data['calificacion'] ?? '';
    $observaciones = $data['observaciones'] ?? '';
    $estado = $data['estado'] ?? '';
    
    if (empty($participanteId) || empty($calificacion) || empty($estado)) {
        enviarRespuesta(['success' => false, 'message' => 'Todos los campos son requeridos']);
    }
    
    // Verificar permisos de docente
    if (!esDocente($usuarioId)) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para calificar'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Verificar que el participante pertenece a un curso del docente
        $stmt = $pdo->prepare("
            SELECT p.id 
            FROM participantes p 
            JOIN curso_promocion cp ON p.curso_promocion_id = cp.id 
            JOIN empleados e ON cp.profesor_id = e.id 
            WHERE p.id = ? AND e.usuario_id = ?
        ");
        $stmt->execute([$participanteId, $usuarioId]);
        
        if (!$stmt->fetch()) {
            enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para calificar este participante']);
        }
        
        // Actualizar calificación
        $stmt = $pdo->prepare("UPDATE inscripciones SET calificacion_final = ?, observaciones = ?, estado = ?, fecha_calificacion = NOW() WHERE id = ?");
        $stmt->execute([$calificacion, $observaciones, $estado, $participanteId]);
        
        // Si está aprobado, generar certificado
        if ($estado === 'completado') {
            $stmt = $pdo->prepare("SELECT id FROM certificados WHERE inscripcion_id = ?");
            $stmt->execute([$participanteId]);
            
            if (!$stmt->fetch()) {
                $codigoCertificado = generarCodigoCertificado();
                $stmt = $pdo->prepare("INSERT INTO certificados (inscripcion_id, codigo_certificado) VALUES (?, ?)");
                $stmt->execute([$participanteId, $codigoCertificado]);
                
                // Crear notificación para el estudiante
                $stmt = $pdo->prepare("
                    SELECT u.id as usuario_id 
                    FROM inscripciones p 
                    JOIN estudiantes e ON p.estudiante_id = e.id 
                    JOIN usuarios u ON e.usuario_id = u.id 
                    WHERE p.id = ?
                ");
                $stmt->execute([$participanteId]);
                $estudiante = $stmt->fetch();
                
                if ($estudiante) {
                    crearNotificacion($estudiante['usuario_id'], '¡Felicidades!', 'Has completado el curso exitosamente. Tu certificado está listo para descargar.', 'success');
                }
            }
        }
        
        enviarRespuesta(['success' => true, 'message' => 'Calificación guardada exitosamente']);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al guardar calificación']);
    }
}

// Función para iniciar sesión con rol específico
function iniciarSesionRol() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $usuarioId = $data['usuario_id'] ?? '';
    $rol = $data['rol'] ?? '';
    
    if (empty($usuarioId) || empty($rol)) {
        enviarRespuesta(['success' => false, 'message' => 'Usuario ID y rol son requeridos']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Obtener información del usuario
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND estado = 'activo'");
        $stmt->execute([$usuarioId]);
        $usuario = $stmt->fetch();
        
        if (!$usuario) {
            enviarRespuesta(['success' => false, 'message' => 'Usuario no encontrado']);
        }
        
        // Verificar que el usuario tiene el rol seleccionado
        $roles = obtenerRolesUsuario($usuarioId);
        if (!in_array($rol, $roles)) {
            enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para acceder con este rol']);
        }
        
        // Guardar en sesión
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['cedula'] = $usuario['cedula'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['apellido'] = $usuario['apellido'];
        $_SESSION['roles'] = $roles;
        $_SESSION['rol_principal'] = $rol;
        $_SESSION['tiene_multiples_roles'] = count($roles) > 1;
        
        // Registrar sesión
        registrarSesion($usuario['id'], $rol);
        
        enviarRespuesta([
            'success' => true,
            'message' => 'Sesión iniciada exitosamente',
            'usuario' => [
                'id' => $usuario['id'],
                'cedula' => $usuario['cedula'],
                'nombre' => $usuario['nombre'],
                'apellido' => $usuario['apellido'],
                'rol' => $rol,
                'roles' => $roles
            ]
        ]);
        
    } catch (PDOException $e) {
        error_log("Error en iniciar sesión con rol: " . $e->getMessage());
        enviarRespuesta(['success' => false, 'message' => 'Error interno del servidor']);
    }
}

// Función para obtener plantilla de certificado
function obtenerPlantillaCertificado() {
    // Verificar permisos de administrador
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para ver plantillas'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM plantilla_certificado WHERE activa = 1 LIMIT 1");
        $stmt->execute();
        $plantilla = $stmt->fetch();
        
        if (!$plantilla) {
            // Crear plantilla por defecto si no existe
            $plantilla_default = [
                'titulo' => 'CERTIFICADO DE PARTICIPACIÓN',
                'subtitulo' => 'Se certifica que',
                'contenido' => 'ha completado exitosamente el curso',
                'firma_director' => 'Director General',
                'firma_profesor' => 'Profesor del Curso',
                'fecha_emision' => 'Fecha de Emisión',
                'codigo_certificado' => 'Código de Certificado',
                'logo_url' => 'assets/logo-imaf.png',
                'color_principal' => '#2c3e50',
                'color_secundario' => '#3498db',
                'fuente_titulo' => 'Arial',
                'fuente_contenido' => 'Arial',
                'tamaño_titulo' => '32px',
                'tamaño_contenido' => '18px'
            ];
            
            enviarRespuesta(['success' => true, 'plantilla' => $plantilla_default]);
        } else {
            enviarRespuesta(['success' => true, 'plantilla' => $plantilla]);
        }
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener plantilla']);
    }
}

// Función para guardar plantilla de certificado
function guardarPlantillaCertificado() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    // Verificar permisos de administrador
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos para modificar plantillas'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    $titulo = $data['titulo'] ?? '';
    $subtitulo = $data['subtitulo'] ?? '';
    $contenido = $data['contenido'] ?? '';
    $firmaDirector = $data['firma_director'] ?? '';
    $firmaProfesor = $data['firma_profesor'] ?? '';
    $fechaEmision = $data['fecha_emision'] ?? '';
    $codigoCertificado = $data['codigo_certificado'] ?? '';
    $logoUrl = $data['logo_url'] ?? '';
    $colorPrincipal = $data['color_principal'] ?? '';
    $colorSecundario = $data['color_secundario'] ?? '';
    $fuenteTitulo = $data['fuente_titulo'] ?? '';
    $fuenteContenido = $data['fuente_contenido'] ?? '';
    $tamañoTitulo = $data['tamaño_titulo'] ?? '';
    $tamañoContenido = $data['tamaño_contenido'] ?? '';
    
    if (empty($titulo) || empty($subtitulo) || empty($contenido)) {
        enviarRespuesta(['success' => false, 'message' => 'Los campos principales son requeridos']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Desactivar plantillas anteriores
        $stmt = $pdo->prepare("UPDATE plantilla_certificado SET activa = 0");
        $stmt->execute();
        
        // Insertar nueva plantilla
        $stmt = $pdo->prepare("
            INSERT INTO plantilla_certificado (
                titulo, subtitulo, contenido, firma_director, firma_profesor,
                fecha_emision, codigo_certificado, logo_url, color_principal,
                color_secundario, fuente_titulo, fuente_contenido, tamaño_titulo,
                tamaño_contenido, activa
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
        ");
        
        $stmt->execute([
            $titulo, $subtitulo, $contenido, $firmaDirector, $firmaProfesor,
            $fechaEmision, $codigoCertificado, $logoUrl, $colorPrincipal,
            $colorSecundario, $fuenteTitulo, $fuenteContenido, $tamañoTitulo,
            $tamañoContenido
        ]);
        
        enviarRespuesta(['success' => true, 'message' => 'Plantilla guardada exitosamente']);
        
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al guardar plantilla']);
    }
}

// Funciones de gestión de categorías
function obtenerCategorias() {
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM categorias ORDER BY estado DESC, nombre");
        $stmt->execute();
        $categorias = $stmt->fetchAll();
        
        enviarRespuesta(['success' => true, 'data' => $categorias]);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener categorías']);
    }
}

function crearCategoria() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = trim($data['nombre'] ?? '');
    
    if (empty($nombre)) {
        enviarRespuesta(['success' => false, 'message' => 'El nombre es requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO categorias (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
        
        enviarRespuesta(['success' => true, 'message' => 'Categoría creada exitosamente']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe una categoría con ese nombre']);
        } else {
            enviarRespuesta(['success' => false, 'message' => 'Error al crear categoría']);
        }
    }
}

function eliminarCategoria() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE categorias SET estado = 'inactivo' WHERE id = ?");
        $stmt->execute([$id]);
        
        enviarRespuesta(['success' => true, 'message' => 'Categoría eliminada exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al eliminar categoría']);
    }
}

// Funciones de gestión de especialidades
function obtenerEspecialidades() {
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM especialidades ORDER BY estado DESC, nombre");
        $stmt->execute();
        $especialidades = $stmt->fetchAll();
        
        enviarRespuesta(['success' => true, 'data' => $especialidades]);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener especialidades']);
    }
}

function crearEspecialidad() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = trim($data['nombre'] ?? '');
    
    if (empty($nombre)) {
        enviarRespuesta(['success' => false, 'message' => 'El nombre es requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO especialidades (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
        
        enviarRespuesta(['success' => true, 'message' => 'Especialidad creada exitosamente']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe una especialidad con ese nombre']);
        } else {
            enviarRespuesta(['success' => false, 'message' => 'Error al crear especialidad']);
        }
    }
}

function eliminarEspecialidad() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE especialidades SET estado = 'inactivo' WHERE id = ?");
        $stmt->execute([$id]);
        
        enviarRespuesta(['success' => true, 'message' => 'Especialidad eliminada exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al eliminar especialidad']);
    }
}

// Funciones de gestión de municipios
function obtenerMunicipios() {
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM municipios ORDER BY estado DESC, nombre");
        $stmt->execute();
        $municipios = $stmt->fetchAll();
        
        enviarRespuesta(['success' => true, 'data' => $municipios]);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener municipios']);
    }
}

function crearMunicipio() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = trim($data['nombre'] ?? '');
    
    if (empty($nombre)) {
        enviarRespuesta(['success' => false, 'message' => 'El nombre es requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO municipios (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
        
        enviarRespuesta(['success' => true, 'message' => 'Municipio creado exitosamente']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe un municipio con ese nombre']);
        } else {
            enviarRespuesta(['success' => false, 'message' => 'Error al crear municipio']);
        }
    }
}

function eliminarMunicipio() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE municipios SET estado = 'inactivo' WHERE id = ?");
        $stmt->execute([$id]);
        
        enviarRespuesta(['success' => true, 'message' => 'Municipio desactivado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al desactivar municipio']);
    }
}

function activarMunicipio() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE municipios SET estado = 'activo' WHERE id = ?");
        $stmt->execute([$id]);
        enviarRespuesta(['success' => true, 'message' => 'Municipio activado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al activar municipio']);
    }
}

// Gestión de niveles
function obtenerNiveles() {
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("SELECT * FROM niveles ORDER BY estado DESC, nombre");
        $stmt->execute();
        $niveles = $stmt->fetchAll();
        enviarRespuesta(['success' => true, 'data' => $niveles]);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener niveles']);
    }
}

function crearNivel() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = trim($data['nombre'] ?? '');
    if ($nombre === '') {
        enviarRespuesta(['success' => false, 'message' => 'El nombre del nivel es requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión a la base de datos']);
    }
    try {
        $stmt = $pdo->prepare("INSERT INTO niveles (nombre, estado) VALUES (?, 'activo')");
        $stmt->execute([$nombre]);
        enviarRespuesta(['success' => true, 'message' => 'Nivel creado exitosamente']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe un nivel con ese nombre']);
        }
        enviarRespuesta(['success' => false, 'message' => 'Error al crear nivel: ' . $e->getMessage()]);
    }
}

function desactivarNivel() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE niveles SET estado = 'inactivo' WHERE id = ?");
        $stmt->execute([$id]);
        enviarRespuesta(['success' => true, 'message' => 'Nivel desactivado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al desactivar nivel']);
    }
}

function activarNivel() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE niveles SET estado = 'activo' WHERE id = ?");
        $stmt->execute([$id]);
        enviarRespuesta(['success' => true, 'message' => 'Nivel activado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al activar nivel']);
    }
}

function crearCursoBase() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = trim($data['nombre'] ?? '');
    $categoriaId = isset($data['categoria_id']) ? (int)$data['categoria_id'] : 0;
    if (empty($nombre) || !$categoriaId) {
        enviarRespuesta(['success' => false, 'message' => 'El nombre y la categoría son requeridos']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("INSERT INTO curso_base (nombre, categoria_id, estado) VALUES (?, ?, 'activo')");
        $stmt->execute([$nombre, $categoriaId]);
        enviarRespuesta(['success' => true, 'message' => 'Curso base creado exitosamente']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe un curso base con ese nombre']);
        } else {
            enviarRespuesta(['success' => false, 'message' => 'Error al crear curso base']);
        }
    }
}

function eliminarCursoBase() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE curso_base SET estado = 'inactivo' WHERE id = ?");
        $stmt->execute([$id]);
        enviarRespuesta(['success' => true, 'message' => 'Curso base eliminado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al eliminar curso base']);
    }
}

function activarCursoBase() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE curso_base SET estado = 'activo' WHERE id = ?");
        $stmt->execute([$id]);
        enviarRespuesta(['success' => true, 'message' => 'Curso base activado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al activar curso base']);
    }
}

function editarCursoBase() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    $nombre = trim($data['nombre'] ?? '');
    $categoriaId = isset($data['categoria_id']) ? (int)$data['categoria_id'] : 0;
    if (!$id || empty($nombre) || !$categoriaId) {
        enviarRespuesta(['success' => false, 'message' => 'ID, nombre y categoría son requeridos']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE curso_base SET nombre = ?, categoria_id = ? WHERE id = ?");
        $stmt->execute([$nombre, $categoriaId, $id]);
        enviarRespuesta(['success' => true, 'message' => 'Curso base actualizado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al actualizar curso base']);
    }
}

// Función para crear usuario
function crearUsuario() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }

    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }

    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $cedula = $_POST['cedula'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $fechaNacimiento = $_POST['fecha_nacimiento'] ?? '';
    $municipio = $_POST['municipio'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    // Recibe especialidades como array (puede venir como string separado por comas)
    $especialidades = $_POST['especialidad'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';
    $confirmarContraseña = $_POST['confirmar_contraseña'] ?? '';

    if (empty($nombre) || empty($apellido) || empty($cedula) || empty($correo) || empty($tipo) || empty($contraseña)) {
        enviarRespuesta(['success' => false, 'message' => 'Los campos obligatorios son requeridos']);
    }

    if ($contraseña !== $confirmarContraseña) {
        enviarRespuesta(['success' => false, 'message' => 'Las contraseñas no coinciden']);
    }

    $categoriaId = isset($_POST['categoria_id']) ? (int)$_POST['categoria_id'] : 0;
    if ($tipo === 'docente' && !$categoriaId) {
        enviarRespuesta(['success' => false, 'message' => 'La categoría es requerida para docentes']);
    }

    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }

    // Obtener ID del municipio si se proporciona
    $municipio_id = null;
    if (!empty($municipio)) {
        $stmt = $pdo->prepare("SELECT id FROM municipios WHERE nombre = ? AND estado = 'activo'");
        $stmt->execute([$municipio]);
        $municipioData = $stmt->fetch();
        
        if (!$municipioData) {
            enviarRespuesta(['success' => false, 'message' => 'Municipio no válido']);
        }
        
        $municipio_id = $municipioData['id'];
    }

    try {
        $pdo->beginTransaction();

        // Verificar si la cédula ya existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE cedula = ?");
        $stmt->execute([$cedula]);
        if ($stmt->fetch()) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe un usuario con esa cédula']);
        }

        // Verificar si el correo ya existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        if ($stmt->fetch()) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe un usuario con ese correo']);
        }

        // Crear usuario
        $contraseñaHash = password_hash($contraseña, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            INSERT INTO usuarios (cedula, nombre, apellido, contraseña, correo, telefono, direccion, municipio_id, fecha_nacimiento, estado) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'activo')
        ");
        $stmt->execute([$cedula, $nombre, $apellido, $contraseñaHash, $correo, $telefono, $direccion, $municipio_id, $fechaNacimiento]);
        $usuarioId = $pdo->lastInsertId();

        // Crear registro según el tipo
        if ($tipo === 'estudiante') {
            $stmt = $pdo->prepare("INSERT INTO estudiantes (usuario_id, estado) VALUES (?, 'activo')");
            $stmt->execute([$usuarioId]);
        } elseif ($tipo === 'docente') {
            // Procesar especialidades como array de IDs
            $especialidadIds = [];
            if (!empty($especialidades)) {
                // Si viene como string separado por comas, conviértelo a array
                if (is_string($especialidades)) {
                    $especialidadesArr = explode(',', $especialidades);
                } else {
                    $especialidadesArr = (array)$especialidades;
                }
                foreach ($especialidadesArr as $espNombre) {
                    $espNombre = trim($espNombre);
                    if ($espNombre) {
                        $stmt = $pdo->prepare("SELECT id FROM especialidades WHERE nombre = ? AND estado = 'activo'");
                        $stmt->execute([$espNombre]);
                        $espData = $stmt->fetch();
                        if ($espData) {
                            $especialidadIds[] = $espData['id'];
                        }
                    }
                }
            }
            // Guarda los IDs como JSON en el campo especialidades
            $especialidadesJson = json_encode($especialidadIds);

            $stmt = $pdo->prepare("INSERT INTO empleados (usuario_id, tipo, categoria_id, estado) VALUES (?, 'docente', ?, 'activo')");
            $stmt->execute([$usuarioId, $categoriaId]);
        } elseif ($tipo === 'administrador') {
            $stmt = $pdo->prepare("INSERT INTO empleados (usuario_id, tipo, estado) VALUES (?, 'administrador', 'activo')");
            $stmt->execute([$usuarioId]);
        }

        // Subir foto si se proporciona
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $resultado = subirArchivo($_FILES['foto'], FOTOS_PERFIL_PATH);
            if ($resultado['success']) {
                $stmt = $pdo->prepare("UPDATE usuarios SET foto_perfil = ? WHERE id = ?");
                $stmt->execute([$resultado['filename'], $usuarioId]);
            }
        }

        $pdo->commit();
        enviarRespuesta(['success' => true, 'message' => 'Usuario creado exitosamente']);

    } catch (PDOException $e) {
        $pdo->rollback();
        // Mensajes más específicos
        if ($e->getCode() == 23000) {
            // Violación de restricción (únicos/foráneas)
            $msg = 'Registro duplicado o restricción violada';
            if (stripos($e->getMessage(), 'usuarios.cedula') !== false) {
                $msg = 'Ya existe un usuario con esa cédula';
            } elseif (stripos($e->getMessage(), 'usuarios.correo') !== false) {
                $msg = 'Ya existe un usuario con ese correo';
            }
            enviarRespuesta(['success' => false, 'message' => $msg]);
        } else {
            enviarRespuesta(['success' => false, 'message' => 'Error al crear usuario: ' . $e->getMessage()]);
        }
    }
}

// Endpoint: Obtener datos de un usuario
function obtenerUsuario() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("SELECT u.*, m.nombre AS municipio FROM usuarios u LEFT JOIN municipios m ON u.municipio_id = m.id WHERE u.id = ?");
        $stmt->execute([$id]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$usuario) {
            enviarRespuesta(['success' => false, 'message' => 'Usuario no encontrado']);
        }
        // Detectar rol y categoría
        $stmt = $pdo->prepare("SELECT tipo, id AS empleado_id, categoria_id FROM empleados WHERE usuario_id = ? AND estado = 'activo' LIMIT 1");
        $stmt->execute([$id]);
        $empleado = $stmt->fetch(PDO::FETCH_ASSOC);
        $rol = $empleado['tipo'] ?? null;
        if (!$rol) {
            $stmt = $pdo->prepare("SELECT id FROM estudiantes WHERE usuario_id = ? AND estado = 'activo'");
            $stmt->execute([$id]);
            $rol = $stmt->fetch() ? 'estudiante' : 'sin_rol';
        }
        // Obtener especialidades si es docente
        // Rol
        $usuario['rol'] = $rol;
        // Si es docente, devolver categoría asociada
        if ($rol === 'docente') {
            $usuario['categoria_id'] = $empleado['categoria_id'] ?? null;
            $catNombre = '';
            if (!empty($empleado['categoria_id'])) {
                $stmtCat = $pdo->prepare("SELECT nombre FROM categorias WHERE id = ?");
                $stmtCat->execute([$empleado['categoria_id']]);
                $catRow = $stmtCat->fetch(PDO::FETCH_ASSOC);
                $catNombre = $catRow ? $catRow['nombre'] : '';
            }
            $usuario['categoria_nombre'] = $catNombre;
        }
        enviarRespuesta(['success' => true, 'data' => $usuario]);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener usuario']);
    }
}

// Endpoint: Editar usuario
function editarUsuario() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $nombre = $data['nombre'] ?? '';
    $apellido = $data['apellido'] ?? '';
    $correo = $data['correo'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $fechaNacimiento = $data['fecha_nacimiento'] ?? '';
    $municipio = $data['municipio'] ?? '';
    $direccion = $data['direccion'] ?? '';
    $tipo = $data['tipo'] ?? '';
    $estado = $data['estado'] ?? '';
    $categoriaId = $data['categoria_id'] ?? null;

    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        // Verificar si el correo ya existe en otro usuario
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
        $stmt->execute([$correo, $id]);
        if ($stmt->fetch()) {
            enviarRespuesta(['success' => false, 'message' => 'El correo electrónico ya está en uso']);
        }
        // Resolver municipio a su ID si viene un nombre
        $municipio_id = null;
        if (!empty($municipio)) {
            $stmtMun = $pdo->prepare("SELECT id FROM municipios WHERE nombre = ? AND estado = 'activo'");
            $stmtMun->execute([$municipio]);
            $munData = $stmtMun->fetch();
            if (!$munData) {
                enviarRespuesta(['success' => false, 'message' => 'Municipio no válido']);
            }
            $municipio_id = $munData['id'];
        }
        // Actualizar datos personales y estado
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, apellido = ?, correo = ?, telefono = ?, fecha_nacimiento = ?, municipio_id = ?, direccion = ?, estado = ? WHERE id = ?");
        $stmt->execute([$nombre, $apellido, $correo, $telefono, $fechaNacimiento, $municipio_id, $direccion, $estado, $id]);

        // Actualizar rol
        if ($tipo) {
            // Eliminar registros de empleados y estudiantes
            $stmt = $pdo->prepare("DELETE FROM empleados WHERE usuario_id = ?");
            $stmt->execute([$id]);
            $stmt = $pdo->prepare("DELETE FROM estudiantes WHERE usuario_id = ?");
            $stmt->execute([$id]);

            // Insertar el nuevo rol
            if ($tipo === 'administrador' || $tipo === 'docente') {
                if ($tipo === 'docente') {
                    if (empty($categoriaId)) {
                        enviarRespuesta(['success' => false, 'message' => 'La categoría es requerida para docentes']);
                    }
                    $stmt = $pdo->prepare("INSERT INTO empleados (usuario_id, tipo, categoria_id, estado) VALUES (?, 'docente', ?, ?)");
                    $stmt->execute([$id, intval($categoriaId), $estado]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO empleados (usuario_id, tipo, estado) VALUES (?, 'administrador', ?)");
                    $stmt->execute([$id, $estado]);
                }
            }
            if ($tipo === 'estudiante') {
                $stmt = $pdo->prepare("INSERT INTO estudiantes (usuario_id, estado) VALUES (?, ?)");
                $stmt->execute([$id, $estado]);
            }
        }

        enviarRespuesta(['success' => true, 'message' => 'Usuario editado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al editar usuario']);
    }
}

// Endpoint: Desactivar usuario
function desactivarUsuario() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET estado = 'inactivo' WHERE id = ?");
        $stmt->execute([$id]);
        enviarRespuesta(['success' => true, 'message' => 'Usuario desactivado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al desactivar usuario']);
    }
}

function activarUsuario() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET estado = 'activo' WHERE id = ?");
        $stmt->execute([$id]);
        enviarRespuesta(['success' => true, 'message' => 'Usuario activado exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al activar usuario']);
    }
}

// Funciones de reportes
function obtenerEstadisticasReportes() {
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Total usuarios
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE estado = 'activo'");
        $stmt->execute();
        $totalUsuarios = $stmt->fetchColumn();
        
        // Cursos disponibles
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM curso_promocion WHERE estado = 'disponible'");
        $stmt->execute();
        $cursosDisponibles = $stmt->fetchColumn();
        
        // Inscripciones pendientes
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones WHERE estado = 'pendiente'");
        $stmt->execute();
        $inscripcionesPendientes = $stmt->fetchColumn();
        
        // Total docentes
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM empleados WHERE tipo = 'docente' AND estado = 'activo'");
        $stmt->execute();
        $totalDocentes = $stmt->fetchColumn();
        
        enviarRespuesta([
            'success' => true,
            'estadisticas' => [
                'total_usuarios' => $totalUsuarios,
                'cursos_disponibles' => $cursosDisponibles,
                'inscripciones_pendientes' => $inscripcionesPendientes,
                'total_docentes' => $totalDocentes
            ]
        ]);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener estadísticas']);
    }
}

function obtenerDatosGraficos() {
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Datos de usuarios
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM estudiantes WHERE estado = 'activo'");
        $stmt->execute();
        $estudiantes = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM empleados WHERE tipo = 'docente' AND estado = 'activo'");
        $stmt->execute();
        $docentes = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM empleados WHERE tipo = 'administrador' AND estado = 'activo'");
        $stmt->execute();
        $administradores = $stmt->fetchColumn();
        
        // Datos de cursos
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM curso_promocion WHERE estado = 'disponible'");
        $stmt->execute();
        $cursosDisponibles = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM curso_promocion WHERE estado = 'en_curso'");
        $stmt->execute();
        $cursosEnCurso = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM curso_promocion WHERE estado = 'terminado'");
        $stmt->execute();
        $cursosTerminados = $stmt->fetchColumn();
        
        // Datos de municipios (top 5)
        $stmt = $pdo->prepare("
            SELECT m.nombre AS municipio, COUNT(*) as cantidad 
            FROM usuarios u
            JOIN municipios m ON u.municipio_id = m.id
            WHERE u.estado = 'activo' AND u.municipio_id IS NOT NULL 
            GROUP BY m.nombre 
            ORDER BY cantidad DESC 
            LIMIT 5
        ");
        $stmt->execute();
        $municipiosData = $stmt->fetchAll();
        
        $municipiosLabels = [];
        $municipiosValues = [];
        foreach ($municipiosData as $row) {
            $municipiosLabels[] = $row['municipio'];
            $municipiosValues[] = $row['cantidad'];
        }
        
        // Datos de tiempo (últimos 6 meses)
        $stmt = $pdo->prepare("
            SELECT DATE_FORMAT(fecha_registro, '%Y-%m') as mes, COUNT(*) as cantidad
            FROM usuarios 
            WHERE fecha_registro >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY mes
            ORDER BY mes
        ");
        $stmt->execute();
        $tiempoData = $stmt->fetchAll();
        
        $tiempoLabels = [];
        $tiempoValues = [];
        foreach ($tiempoData as $row) {
            $tiempoLabels[] = $row['mes'];
            $tiempoValues[] = $row['cantidad'];
        }
        
        enviarRespuesta([
            'success' => true,
            'datos' => [
                'usuarios' => [
                    'estudiantes' => $estudiantes,
                    'docentes' => $docentes,
                    'administradores' => $administradores
                ],
                'cursos' => [
                    'disponibles' => $cursosDisponibles,
                    'en_curso' => $cursosEnCurso,
                    'terminados' => $cursosTerminados
                ],
                'municipios' => [
                    'labels' => $municipiosLabels,
                    'data' => $municipiosValues
                ],
                'tiempo' => [
                    'labels' => $tiempoLabels,
                    'data' => $tiempoValues
                ]
            ]
        ]);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener datos de gráficos']);
    }
}

// Función para obtener cursos base
function obtenerCursosBase() {
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM curso_base ORDER BY estado DESC, nombre");
        $stmt->execute();
        $cursos = $stmt->fetchAll();
        
        enviarRespuesta(['success' => true, 'data' => $cursos]);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener cursos base']);
    }
}

// Función para obtener profesores
function obtenerProfesores() {
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    
    try {
        // Trae empleados docentes con JSON de especialidades
        $stmt = $pdo->prepare("
            SELECT e.id, e.usuario_id, e.especialidades, u.nombre, u.apellido
            FROM empleados e
            JOIN usuarios u ON e.usuario_id = u.id
            WHERE e.tipo = 'docente' AND e.estado = 'activo' AND u.estado = 'activo'
            ORDER BY u.nombre, u.apellido
        ");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $profesores = [];
        foreach ($rows as $row) {
            $especialidadesNombres = '';
            if (!empty($row['especialidades'])) {
                $ids = json_decode($row['especialidades'], true);
                if (is_array($ids) && count($ids) > 0) {
                    $placeholders = implode(',', array_fill(0, count($ids), '?'));
                    $stmtEsp = $pdo->prepare("SELECT nombre FROM especialidades WHERE id IN ($placeholders) AND estado = 'activo'");
                    $stmtEsp->execute(array_map('intval', $ids));
                    $nombres = $stmtEsp->fetchAll(PDO::FETCH_COLUMN);
                    if ($nombres) {
                        $especialidadesNombres = implode(', ', $nombres);
                    }
                }
            }
            $profesores[] = [
                'id' => (int)$row['id'],
                'usuario_id' => (int)$row['usuario_id'],
                'nombre' => $row['nombre'],
                'apellido' => $row['apellido'],
                'especialidad' => $especialidadesNombres
            ];
        }
        
        enviarRespuesta(['success' => true, 'data' => $profesores]);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al obtener profesores']);
    }
}

// Funciones de edición
function editarCategoria() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    $nombre = trim($data['nombre'] ?? '');
    if (!$id || $nombre === '') {
        enviarRespuesta(['success' => false, 'message' => 'ID y nombre son requeridos']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE categorias SET nombre = ? WHERE id = ?");
        $stmt->execute([$nombre, $id]);
        enviarRespuesta(['success' => true, 'message' => 'Categoría actualizada exitosamente']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe una categoría con ese nombre']);
        }
        enviarRespuesta(['success' => false, 'message' => 'Error al actualizar categoría']);
    }
}

function editarEspecialidad() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    $nombre = trim($data['nombre'] ?? '');
    if (!$id || $nombre === '') {
        enviarRespuesta(['success' => false, 'message' => 'ID y nombre son requeridos']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE especialidades SET nombre = ? WHERE id = ?");
        $stmt->execute([$nombre, $id]);
        enviarRespuesta(['success' => true, 'message' => 'Especialidad actualizada exitosamente']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe una especialidad con ese nombre']);
        }
        enviarRespuesta(['success' => false, 'message' => 'Error al actualizar especialidad']);
    }
}

function editarMunicipio() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    $nombre = trim($data['nombre'] ?? '');
    if (!$id || $nombre === '') {
        enviarRespuesta(['success' => false, 'message' => 'ID y nombre son requeridos']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE municipios SET nombre = ? WHERE id = ?");
        $stmt->execute([$nombre, $id]);
        enviarRespuesta(['success' => true, 'message' => 'Municipio actualizado exitosamente']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe un municipio con ese nombre']);
        }
        enviarRespuesta(['success' => false, 'message' => 'Error al actualizar municipio']);
    }
}

function editarNivel() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    $nombre = trim($data['nombre'] ?? '');
    if (!$id || $nombre === '') {
        enviarRespuesta(['success' => false, 'message' => 'ID y nombre son requeridos']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE niveles SET nombre = ? WHERE id = ?");
        $stmt->execute([$nombre, $id]);
        enviarRespuesta(['success' => true, 'message' => 'Nivel actualizado exitosamente']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            enviarRespuesta(['success' => false, 'message' => 'Ya existe un nivel con ese nombre']);
        }
        enviarRespuesta(['success' => false, 'message' => 'Error al actualizar nivel']);
    }
}

function activarCategoria() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE categorias SET estado = 'activo' WHERE id = ?");
        $stmt->execute([$id]);
        enviarRespuesta(['success' => true, 'message' => 'Categoría activada exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al activar categoría']);
    }
}

function activarEspecialidad() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        enviarRespuesta(['success' => false, 'message' => 'Método no permitido'], 405);
    }
    if (!esAdministrador($_SESSION['usuario_id'])) {
        enviarRespuesta(['success' => false, 'message' => 'No tienes permisos'], 403);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? 0;
    if (!$id) {
        enviarRespuesta(['success' => false, 'message' => 'ID requerido']);
    }
    $pdo = getDBConnection();
    if (!$pdo) {
        enviarRespuesta(['success' => false, 'message' => 'Error de conexión']);
    }
    try {
        $stmt = $pdo->prepare("UPDATE especialidades SET estado = 'activo' WHERE id = ?");
        $stmt->execute([$id]);
        enviarRespuesta(['success' => true, 'message' => 'Especialidad activada exitosamente']);
    } catch (PDOException $e) {
        enviarRespuesta(['success' => false, 'message' => 'Error al activar especialidad']);
    }
}
?>
