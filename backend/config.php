<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'cursos_imaf');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('APP_NAME', 'IMAF - Instituto de Enseñanza');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/cursos-imaf');

// Configuración de archivos
define('UPLOAD_PATH', 'uploads/');
define('CURSOS_PATH', 'uploads/cursos/');
define('FOTOS_PERFIL_PATH', 'uploads/fotos_perfil/');
define('COMPROBANTES_PATH', 'uploads/comprobantes/');
define('CURSOS_FOTOS_PATH', __DIR__ . '/../uploads/cursos/');

// Configuración de sesiones
define('SESSION_TIMEOUT', 3600); // 1 hora en segundos

// Configuración de seguridad
define('PASSWORD_MIN_LENGTH', 6);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutos

// Municipios disponibles
define('MUNICIPIOS', [
    'San Felipe',
    'Independencia', 
    'Cocorote',
    'Sucre',
    'La Trinidad',
    'Urachiche',
    'Nirgua',
    'Arístides Bastidas',
    'Bolívar',
    'Bruzual',
    'Manuel Monge',
    'José Antonio Páez',
    'Peña',
    'Veroes'
]);

// Categorías de cursos
define('CATEGORIAS_CURSOS', [
    'manualidades',
    'belleza',
    'salud',
    'tecnologia',
    'gastronomia',
    'arte',
    'deportes',
    'idiomas',
    'otros'
]);

// Niveles de cursos
define('NIVELES_CURSOS', [
    'basico',
    'intermedio',
    'avanzado'
]);

// Estados de cursos promoción
define('ESTADOS_CURSO', [
    'disponible',
    'en_curso',
    'terminado',
    'cancelado'
]);

// Estados de participantes
define('ESTADOS_PARTICIPANTE', [
    'pendiente',
    'aprobado',
    'rechazado',
    'en_curso',
    'completado',
    'reprobado'
]);

// Tipos de empleados
define('TIPOS_EMPLEADO', [
    'administrador',
    'docente'
]);

// Tipos de notificaciones
define('TIPOS_NOTIFICACION', [
    'info',
    'success',
    'warning',
    'error'
]);

// Función para obtener la conexión a la base de datos
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Error de conexión a la base de datos: " . $e->getMessage());
        return null;
    }
}

// Función para iniciar sesión segura
function iniciarSesionSegura() {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', 0); // Cambiar a 1 en producción con HTTPS
        session_start();
    }
}

// Función para limpiar datos de entrada
function limpiarDatos($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Función para generar token CSRF
function generarTokenCSRF() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Función para verificar token CSRF
function verificarTokenCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Función para generar código de certificado
function generarCodigoCertificado() {
    return 'CERT-' . strtoupper(substr(md5(uniqid()), 0, 8)) . '-' . date('Y');
}

// Función para formatear fecha
function formatearFecha($fecha, $formato = 'd/m/Y') {
    if (empty($fecha)) return '';
    $date = new DateTime($fecha);
    return $date->format($formato);
}

// Función para validar email
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Función para validar cédula venezolana
function validarCedula($cedula) {
    // Permitir 'admin' para el administrador
    if ($cedula === 'admin') return true;
    
    // Validar formato de cédula venezolana (7-8 dígitos)
    return preg_match('/^[0-9]{7,8}$/', $cedula);
}

// Función para subir archivo
function subirArchivo($archivo, $directorio, $nombreArchivo = null) {
    if (!isset($archivo['error']) || is_array($archivo['error'])) {
        return ['success' => false, 'message' => 'Error en el archivo'];
    }

    switch ($archivo['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return ['success' => false, 'message' => 'No se subió ningún archivo'];
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return ['success' => false, 'message' => 'El archivo es demasiado grande'];
        default:
            return ['success' => false, 'message' => 'Error desconocido'];
    }

    // Verificar tamaño (5MB máximo)
    if ($archivo['size'] > 5000000) {
        return ['success' => false, 'message' => 'El archivo es demasiado grande (máximo 5MB)'];
    }

    // Verificar tipo de archivo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($archivo['tmp_name']);
    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
    
    if (!in_array($mimeType, $tiposPermitidos)) {
        return ['success' => false, 'message' => 'Tipo de archivo no permitido'];
    }

    // Generar nombre único si no se proporciona
    if (!$nombreArchivo) {
        $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombreArchivo = uniqid() . '.' . $extension;
    }

    // Crear directorio si no existe
    if (!is_dir($directorio)) {
        mkdir($directorio, 0755, true);
    }

    $rutaCompleta = $directorio . $nombreArchivo;
    
    if (move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
        return ['success' => true, 'filename' => $nombreArchivo, 'path' => $rutaCompleta];
    } else {
        return ['success' => false, 'message' => 'Error al mover el archivo'];
    }
}

// Función para eliminar archivo
function eliminarArchivo($rutaArchivo) {
    if (file_exists($rutaArchivo)) {
        return unlink($rutaArchivo);
    }
    return true;
}

// Función para enviar respuesta JSON
function enviarRespuesta($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Función para registrar actividad
function registrarActividad($usuarioId, $accion, $detalles = '') {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO actividad_log (usuario_id, accion, detalles, fecha, ip_address) VALUES (?, ?, ?, NOW(), ?)");
        return $stmt->execute([$usuarioId, $accion, $detalles, $_SERVER['REMOTE_ADDR'] ?? '']);
    } catch (PDOException $e) {
        error_log("Error al registrar actividad: " . $e->getMessage());
        return false;
    }
}

// Función para crear notificación
function crearNotificacion($usuarioId, $titulo, $mensaje, $tipo = 'info') {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO notificaciones (usuario_id, titulo, mensaje, tipo) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$usuarioId, $titulo, $mensaje, $tipo]);
    } catch (PDOException $e) {
        error_log("Error al crear notificación: " . $e->getMessage());
        return false;
    }
}

// Función para obtener usuario por cédula
function obtenerUsuarioPorCedula($cedula) {
    $pdo = getDBConnection();
    if (!$pdo) return null;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE cedula = ? AND estado = 'activo'");
        $stmt->execute([$cedula]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error al obtener usuario: " . $e->getMessage());
        return null;
    }
}

// Función para verificar si usuario es administrador
function esAdministrador($usuarioId) {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM empleados WHERE usuario_id = ? AND tipo = 'administrador' AND estado = 'activo'");
        $stmt->execute([$usuarioId]);
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error al verificar administrador: " . $e->getMessage());
        return false;
    }
}

// Función para verificar si usuario es docente
function esDocente($usuarioId) {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM empleados WHERE usuario_id = ? AND tipo = 'docente' AND estado = 'activo'");
        $stmt->execute([$usuarioId]);
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error al verificar docente: " . $e->getMessage());
        return false;
    }
}

// Función para verificar si usuario es estudiante
function esEstudiante($usuarioId) {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM estudiantes WHERE usuario_id = ? AND estado = 'activo'");
        $stmt->execute([$usuarioId]);
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error al verificar estudiante: " . $e->getMessage());
        return false;
    }
}

// Función para obtener roles de usuario
function obtenerRolesUsuario($usuarioId) {
    $roles = [];
    
    if (esAdministrador($usuarioId)) {
        $roles[] = 'administrador';
    }
    
    if (esDocente($usuarioId)) {
        $roles[] = 'docente';
    }
    
    if (esEstudiante($usuarioId)) {
        $roles[] = 'estudiante';
    }
    
    return $roles;
}

// Función para determinar el rol principal del usuario
function obtenerRolPrincipal($usuarioId) {
    $roles = obtenerRolesUsuario($usuarioId);
    
    if (in_array('administrador', $roles)) {
        return 'administrador';
    } elseif (in_array('docente', $roles)) {
        return 'docente';
    } elseif (in_array('estudiante', $roles)) {
        return 'estudiante';
    }
    
    return null;
}

// Función para verificar si usuario tiene múltiples roles
function tieneMultiplesRoles($usuarioId) {
    return count(obtenerRolesUsuario($usuarioId)) > 1;
}
?>
