<?php
// Script de instalación automática para el sistema IMAF
error_reporting(E_ALL);
ini_set('display_errors', 1);

$step = $_GET['step'] ?? 1;
$error = '';
$success = '';

// Configuración de base de datos
$db_config = [
    'host' => 'localhost',
    'name' => 'cursos_imaf',
    'user' => 'root',
    'pass' => ''
];

// Función para conectar a MySQL sin base de datos específica
function connectMySQL($host, $user, $pass) {
    try {
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        return false;
    }
}

// Función para ejecutar SQL
function executeSQL($pdo, $sql) {
    try {
        $pdo->exec($sql);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// Procesar formularios
if ($_POST) {
    switch ($step) {
        case 1:
            // Verificar conexión a MySQL
            $pdo = connectMySQL($_POST['host'], $_POST['user'], $_POST['pass']);
            if ($pdo) {
                $_SESSION['db_config'] = $_POST;
                header('Location: install.php?step=2');
                exit;
            } else {
                $error = 'No se pudo conectar a MySQL. Verifica las credenciales.';
            }
            break;
            
        case 2:
            // Crear base de datos y tablas
            $config = $_SESSION['db_config'];
            $pdo = connectMySQL($config['host'], $config['user'], $config['pass']);
            
            if ($pdo) {
                // Crear base de datos
                if (executeSQL($pdo, "CREATE DATABASE IF NOT EXISTS `{$config['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
                    $pdo->exec("USE `{$config['name']}`");
                    
                    // Leer y ejecutar database.sql
                    $sql_file = 'database.sql';
                    if (file_exists($sql_file)) {
                        $sql_content = file_get_contents($sql_file);
                        $sql_statements = explode(';', $sql_content);
                        
                        $success_count = 0;
                        foreach ($sql_statements as $statement) {
                            $statement = trim($statement);
                            if (!empty($statement) && !preg_match('/^--/', $statement)) {
                                if (executeSQL($pdo, $statement)) {
                                    $success_count++;
                                }
                            }
                        }
                        
                        if ($success_count > 0) {
                            // Actualizar config.php
                            $config_content = "<?php
// Configuración de la base de datos
define('DB_HOST', '{$config['host']}');
define('DB_NAME', '{$config['name']}');
define('DB_USER', '{$config['user']}');
define('DB_PASS', '{$config['pass']}');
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
        \$dsn = \"mysql:host=\" . DB_HOST . \";dbname=\" . DB_NAME . \";charset=\" . DB_CHARSET;
        \$pdo = new PDO(\$dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return \$pdo;
    } catch (PDOException \$e) {
        error_log(\"Error de conexión a la base de datos: \" . \$e->getMessage());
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
function limpiarDatos(\$data) {
    \$data = trim(\$data);
    \$data = stripslashes(\$data);
    \$data = htmlspecialchars(\$data);
    return \$data;
}

// Función para generar token CSRF
function generarTokenCSRF() {
    if (!isset(\$_SESSION['csrf_token'])) {
        \$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return \$_SESSION['csrf_token'];
}

// Función para verificar token CSRF
function verificarTokenCSRF(\$token) {
    return isset(\$_SESSION['csrf_token']) && hash_equals(\$_SESSION['csrf_token'], \$token);
}

// Función para generar código de certificado
function generarCodigoCertificado() {
    return 'CERT-' . strtoupper(substr(md5(uniqid()), 0, 8)) . '-' . date('Y');
}

// Función para formatear fecha
function formatearFecha(\$fecha, \$formato = 'd/m/Y') {
    if (empty(\$fecha)) return '';
    \$date = new DateTime(\$fecha);
    return \$date->format(\$formato);
}

// Función para validar email
function validarEmail(\$email) {
    return filter_var(\$email, FILTER_VALIDATE_EMAIL);
}

// Función para validar cédula venezolana
function validarCedula(\$cedula) {
    // Permitir 'admin' para el administrador
    if (\$cedula === 'admin') return true;
    
    // Validar formato de cédula venezolana (7-8 dígitos)
    return preg_match('/^[0-9]{7,8}$/', \$cedula);
}

// Función para subir archivo
function subirArchivo(\$archivo, \$directorio, \$nombreArchivo = null) {
    if (!isset(\$archivo['error']) || is_array(\$archivo['error'])) {
        return ['success' => false, 'message' => 'Error en el archivo'];
    }

    switch (\$archivo['error']) {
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
    if (\$archivo['size'] > 5000000) {
        return ['success' => false, 'message' => 'El archivo es demasiado grande (máximo 5MB)'];
    }

    // Verificar tipo de archivo
    \$finfo = new finfo(FILEINFO_MIME_TYPE);
    \$mimeType = \$finfo->file(\$archivo['tmp_name']);
    \$tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
    
    if (!in_array(\$mimeType, \$tiposPermitidos)) {
        return ['success' => false, 'message' => 'Tipo de archivo no permitido'];
    }

    // Generar nombre único si no se proporciona
    if (!\$nombreArchivo) {
        \$extension = pathinfo(\$archivo['name'], PATHINFO_EXTENSION);
        \$nombreArchivo = uniqid() . '.' . \$extension;
    }

    // Crear directorio si no existe
    if (!is_dir(\$directorio)) {
        mkdir(\$directorio, 0755, true);
    }

    \$rutaCompleta = \$directorio . \$nombreArchivo;
    
    if (move_uploaded_file(\$archivo['tmp_name'], \$rutaCompleta)) {
        return ['success' => true, 'filename' => \$nombreArchivo, 'path' => \$rutaCompleta];
    } else {
        return ['success' => false, 'message' => 'Error al mover el archivo'];
    }
}

// Función para eliminar archivo
function eliminarArchivo(\$rutaArchivo) {
    if (file_exists(\$rutaArchivo)) {
        return unlink(\$rutaArchivo);
    }
    return true;
}

// Función para enviar respuesta JSON
function enviarRespuesta(\$data, \$statusCode = 200) {
    http_response_code(\$statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(\$data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Función para registrar actividad
function registrarActividad(\$usuarioId, \$accion, \$detalles = '') {
    \$pdo = getDBConnection();
    if (!\$pdo) return false;
    
    try {
        \$stmt = \$pdo->prepare(\"INSERT INTO actividad_log (usuario_id, accion, detalles, fecha, ip_address) VALUES (?, ?, ?, NOW(), ?)\");
        return \$stmt->execute([\$usuarioId, \$accion, \$detalles, \$_SERVER['REMOTE_ADDR'] ?? '']);
    } catch (PDOException \$e) {
        error_log(\"Error al registrar actividad: \" . \$e->getMessage());
        return false;
    }
}

// Función para crear notificación
function crearNotificacion(\$usuarioId, \$titulo, \$mensaje, \$tipo = 'info') {
    \$pdo = getDBConnection();
    if (!\$pdo) return false;
    
    try {
        \$stmt = \$pdo->prepare(\"INSERT INTO notificaciones (usuario_id, titulo, mensaje, tipo) VALUES (?, ?, ?, ?)\");
        return \$stmt->execute([\$usuarioId, \$titulo, \$mensaje, \$tipo]);
    } catch (PDOException \$e) {
        error_log(\"Error al crear notificación: \" . \$e->getMessage());
        return false;
    }
}

// Función para obtener usuario por cédula
function obtenerUsuarioPorCedula(\$cedula) {
    \$pdo = getDBConnection();
    if (!\$pdo) return null;
    
    try {
        \$stmt = \$pdo->prepare(\"SELECT * FROM usuarios WHERE cedula = ? AND estado = 'activo'\");
        \$stmt->execute([\$cedula]);
        return \$stmt->fetch();
    } catch (PDOException \$e) {
        error_log(\"Error al obtener usuario: \" . \$e->getMessage());
        return null;
    }
}

// Función para verificar si usuario es administrador
function esAdministrador(\$usuarioId) {
    \$pdo = getDBConnection();
    if (!\$pdo) return false;
    
    try {
        \$stmt = \$pdo->prepare(\"SELECT COUNT(*) FROM empleados WHERE usuario_id = ? AND tipo = 'administrador' AND estado = 'activo'\");
        \$stmt->execute([\$usuarioId]);
        return \$stmt->fetchColumn() > 0;
    } catch (PDOException \$e) {
        error_log(\"Error al verificar administrador: \" . \$e->getMessage());
        return false;
    }
}

// Función para verificar si usuario es docente
function esDocente(\$usuarioId) {
    \$pdo = getDBConnection();
    if (!\$pdo) return false;
    
    try {
        \$stmt = \$pdo->prepare(\"SELECT COUNT(*) FROM empleados WHERE usuario_id = ? AND tipo = 'docente' AND estado = 'activo'\");
        \$stmt->execute([\$usuarioId]);
        return \$stmt->fetchColumn() > 0;
    } catch (PDOException \$e) {
        error_log(\"Error al verificar docente: \" . \$e->getMessage());
        return false;
    }
}

// Función para verificar si usuario es estudiante
function esEstudiante(\$usuarioId) {
    \$pdo = getDBConnection();
    if (!\$pdo) return false;
    
    try {
        \$stmt = \$pdo->prepare(\"SELECT COUNT(*) FROM estudiantes WHERE usuario_id = ? AND estado = 'activo'\");
        \$stmt->execute([\$usuarioId]);
        return \$stmt->fetchColumn() > 0;
    } catch (PDOException \$e) {
        error_log(\"Error al verificar estudiante: \" . \$e->getMessage());
        return false;
    }
}

// Función para obtener roles de usuario
function obtenerRolesUsuario(\$usuarioId) {
    \$roles = [];
    
    if (esAdministrador(\$usuarioId)) {
        \$roles[] = 'administrador';
    }
    
    if (esDocente(\$usuarioId)) {
        \$roles[] = 'docente';
    }
    
    if (esEstudiante(\$usuarioId)) {
        \$roles[] = 'estudiante';
    }
    
    return \$roles;
}

// Función para determinar el rol principal del usuario
function obtenerRolPrincipal(\$usuarioId) {
    \$roles = obtenerRolesUsuario(\$usuarioId);
    
    if (in_array('administrador', \$roles)) {
        return 'administrador';
    } elseif (in_array('docente', \$roles)) {
        return 'docente';
    } elseif (in_array('estudiante', \$roles)) {
        return 'estudiante';
    }
    
    return null;
}

// Función para verificar si usuario tiene múltiples roles
function tieneMultiplesRoles(\$usuarioId) {
    return count(obtenerRolesUsuario(\$usuarioId)) > 1;
}
?>";
                            
                            if (file_put_contents('backend/config.php', $config_content)) {
                                $success = 'Base de datos creada exitosamente. El sistema está listo para usar.';
                                $step = 3;
                            } else {
                                $error = 'Error al crear el archivo de configuración.';
                            }
                        } else {
                            $error = 'Error al ejecutar el script SQL.';
                        }
                    } else {
                        $error = 'No se encontró el archivo database.sql';
                    }
                } else {
                    $error = 'Error al crear la base de datos.';
                }
            } else {
                $error = 'Error de conexión a MySQL.';
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación - Sistema IMAF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        
        .install-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 600px;
            width: 100%;
        }
        
        .install-header {
            background: linear-gradient(45deg, #321fdb, #2eb85c);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .install-body {
            padding: 2rem;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .step.active {
            background-color: #321fdb;
            color: white;
        }
        
        .step.completed {
            background-color: #2eb85c;
            color: white;
        }
        
        .step-connector {
            width: 50px;
            height: 2px;
            background-color: #e9ecef;
            margin: 0 5px;
            align-self: center;
        }
        
        .step-connector.completed {
            background-color: #2eb85c;
        }
        
        .btn-install {
            background: linear-gradient(45deg, #321fdb, #2eb85c);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-install:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(50, 31, 219, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="install-container">
            <div class="install-header">
                <i class="bi bi-gear" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h2>Instalación del Sistema IMAF</h2>
                <p>Configuración automática del sistema de gestión de cursos</p>
            </div>
            
            <div class="install-body">
                <!-- Indicador de pasos -->
                <div class="step-indicator">
                    <div class="step <?php echo $step >= 1 ? ($step > 1 ? 'completed' : 'active') : ''; ?>">1</div>
                    <div class="step-connector <?php echo $step > 1 ? 'completed' : ''; ?>"></div>
                    <div class="step <?php echo $step >= 2 ? ($step > 2 ? 'completed' : 'active') : ''; ?>">2</div>
                    <div class="step-connector <?php echo $step > 2 ? 'completed' : ''; ?>"></div>
                    <div class="step <?php echo $step >= 3 ? 'active' : ''; ?>">3</div>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <?php if ($step == 1): ?>
                    <!-- Paso 1: Configuración de Base de Datos -->
                    <h4 class="mb-3">Configuración de Base de Datos</h4>
                    <p class="text-muted mb-4">Ingresa las credenciales de tu servidor MySQL:</p>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="host" class="form-label">Host</label>
                            <input type="text" class="form-control" id="host" name="host" value="localhost" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre de Base de Datos</label>
                            <input type="text" class="form-control" id="name" name="name" value="cursos_imaf" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="user" class="form-label">Usuario</label>
                            <input type="text" class="form-control" id="user" name="user" value="root" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="pass" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="pass" name="pass">
                        </div>
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-install">
                                <i class="bi bi-arrow-right me-2"></i>Continuar
                            </button>
                        </div>
                    </form>

                <?php elseif ($step == 2): ?>
                    <!-- Paso 2: Creación de Base de Datos -->
                    <h4 class="mb-3">Creando Base de Datos</h4>
                    <p class="text-muted mb-4">Se está creando la base de datos y las tablas necesarias...</p>
                    
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="mt-3">Procesando...</p>
                    </div>

                <?php elseif ($step == 3): ?>
                    <!-- Paso 3: Instalación Completada -->
                    <h4 class="mb-3">¡Instalación Completada!</h4>
                    <p class="text-muted mb-4">El sistema IMAF ha sido instalado exitosamente.</p>
                    
                    <div class="alert alert-info">
                        <h6><i class="bi bi-info-circle me-2"></i>Credenciales por Defecto</h6>
                        <p class="mb-1"><strong>Cédula:</strong> admin</p>
                        <p class="mb-0"><strong>Contraseña:</strong> admin</p>
                    </div>
                    
                    <div class="alert alert-warning">
                        <h6><i class="bi bi-exclamation-triangle me-2"></i>Importante</h6>
                        <p class="mb-0">Por seguridad, cambia la contraseña del administrador después del primer inicio de sesión.</p>
                    </div>
                    
                    <div class="text-center">
                        <a href="login.php" class="btn btn-primary btn-install">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Ir al Login
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-submit en paso 2
        <?php if ($step == 2): ?>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';
                document.body.appendChild(form);
                form.submit();
            }, 2000);
        });
        <?php endif; ?>
    </script>
</body>
</html>
