<?php
require_once 'config.php';
iniciarSesionSegura();

// Verificar que el usuario esté logueado y sea administrador
if (!isset($_SESSION['usuario_id']) || !esAdministrador($_SESSION['usuario_id'])) {
    http_response_code(403);
    echo 'No tienes permisos para acceder a este reporte';
    exit();
}

$pdo = getDBConnection();
if (!$pdo) {
    echo 'Error de conexión a la base de datos';
    exit();
}

try {
    // Obtener datos para el reporte
    $datos = [];
    
    // Usuarios
    $stmt = $pdo->prepare("
        SELECT u.*, 
               m.nombre AS municipio,
               CASE 
                   WHEN e.tipo = 'administrador' THEN 'Administrador'
                   WHEN e.tipo = 'docente' THEN 'Docente'
                   WHEN est.id IS NOT NULL THEN 'Estudiante'
                   ELSE 'Sin rol'
               END as rol_usuario,
               e.especialidad
        FROM usuarios u
        LEFT JOIN municipios m ON u.municipio_id = m.id
        LEFT JOIN empleados e ON u.id = e.usuario_id
        LEFT JOIN estudiantes est ON u.id = est.usuario_id
        WHERE u.estado = 'activo'
        ORDER BY u.fecha_registro DESC
    ");
    $stmt->execute();
    $datos['usuarios'] = $stmt->fetchAll();
    
    // Cursos
    $stmt = $pdo->prepare("
        SELECT cp.*, cb.nombre as nombre_curso_base,
               CONCAT(u.nombre, ' ', u.apellido) as nombre_profesor
        FROM curso_promocion cp
        JOIN curso_base cb ON cp.curso_base_id = cb.id
        LEFT JOIN empleados e ON cp.profesor_id = e.id
        LEFT JOIN usuarios u ON e.usuario_id = u.id
        ORDER BY cp.fecha_creacion DESC
    ");
    $stmt->execute();
    $datos['cursos'] = $stmt->fetchAll();
    
    // Inscripciones
    $stmt = $pdo->prepare("
        SELECT p.*, 
               CONCAT(u.nombre, ' ', u.apellido) as nombre_estudiante,
               cb.nombre as nombre_curso
        FROM participantes p
        JOIN estudiantes est ON p.estudiante_id = est.id
        JOIN usuarios u ON est.usuario_id = u.id
        JOIN curso_promocion cp ON p.curso_promocion_id = cp.id
        JOIN curso_base cb ON cp.curso_base_id = cb.id
        ORDER BY p.fecha_inscripcion DESC
    ");
    $stmt->execute();
    $datos['inscripciones'] = $stmt->fetchAll();
    
    // Certificados
    $stmt = $pdo->prepare("
        SELECT c.*, 
               CONCAT(u.nombre, ' ', u.apellido) as nombre_estudiante,
               cb.nombre as nombre_curso
        FROM certificados c
        JOIN participantes p ON c.participante_id = p.id
        JOIN estudiantes est ON p.estudiante_id = est.id
        JOIN usuarios u ON est.usuario_id = u.id
        JOIN curso_promocion cp ON p.curso_promocion_id = cp.id
        JOIN curso_base cb ON cp.curso_base_id = cb.id
        ORDER BY c.fecha_emision DESC
    ");
    $stmt->execute();
    $datos['certificados'] = $stmt->fetchAll();
    
    // Generar CSV (formato compatible con Excel)
    $filename = 'reporte_imaf_' . date('Y-m-d_H-i-s') . '.csv';
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // BOM para UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Escribir datos de usuarios
    fputcsv($output, ['=== USUARIOS ===']);
    fputcsv($output, ['ID', 'Cédula', 'Nombre', 'Apellido', 'Correo', 'Teléfono', 'Municipio', 'Dirección', 'Fecha Nacimiento', 'Rol', 'Especialidad', 'Fecha Registro', 'Estado']);
    
    foreach ($datos['usuarios'] as $usuario) {
        fputcsv($output, [
            $usuario['id'],
            $usuario['cedula'],
            $usuario['nombre'],
            $usuario['apellido'],
            $usuario['correo'],
            $usuario['telefono'],
            $usuario['municipio'],
            $usuario['direccion'],
            $usuario['fecha_nacimiento'],
            $usuario['rol_usuario'],
            $usuario['especialidad'] ?? '',
            $usuario['fecha_registro'],
            $usuario['estado']
        ]);
    }
    
    fputcsv($output, []); // Línea en blanco
    
    // Escribir datos de cursos
    fputcsv($output, ['=== CURSOS ===']);
    fputcsv($output, ['ID', 'Curso Base', 'Profesor', 'Fecha Inicio', 'Fecha Fin', 'Días', 'Hora', 'Categoría', 'Precio', 'Cupo', 'Estado', 'Fecha Creación']);
    
    foreach ($datos['cursos'] as $curso) {
        fputcsv($output, [
            $curso['id'],
            $curso['nombre_curso_base'],
            $curso['nombre_profesor'] ?? 'Sin asignar',
            $curso['fecha_inicio'],
            $curso['fecha_fin'],
            $curso['dias_clase'],
            $curso['hora_clase'],
            $curso['categoria'],
            $curso['precio'],
            $curso['cupo'],
            $curso['estado'],
            $curso['fecha_creacion']
        ]);
    }
    
    fputcsv($output, []); // Línea en blanco
    
    // Escribir datos de inscripciones
    fputcsv($output, ['=== INSCRIPCIONES ===']);
    fputcsv($output, ['ID', 'Estudiante', 'Curso', 'Estado', 'Calificación', 'Observaciones', 'Fecha Inscripción', 'Fecha Calificación']);
    
    foreach ($datos['inscripciones'] as $inscripcion) {
        fputcsv($output, [
            $inscripcion['id'],
            $inscripcion['nombre_estudiante'],
            $inscripcion['nombre_curso'],
            $inscripcion['estado'],
            $inscripcion['calificacion_final'] ?? '',
            $inscripcion['observaciones'] ?? '',
            $inscripcion['fecha_inscripcion'],
            $inscripcion['fecha_calificacion'] ?? ''
        ]);
    }
    
    fputcsv($output, []); // Línea en blanco
    
    // Escribir datos de certificados
    fputcsv($output, ['=== CERTIFICADOS ===']);
    fputcsv($output, ['ID', 'Estudiante', 'Curso', 'Código', 'Fecha Emisión']);
    
    foreach ($datos['certificados'] as $certificado) {
        fputcsv($output, [
            $certificado['id'],
            $certificado['nombre_estudiante'],
            $certificado['nombre_curso'],
            $certificado['codigo_certificado'],
            $certificado['fecha_emision']
        ]);
    }
    
    fclose($output);
    
} catch (Exception $e) {
    echo 'Error al generar reporte: ' . $e->getMessage();
}
?>
