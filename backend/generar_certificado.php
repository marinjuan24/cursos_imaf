<?php
require_once 'config.php';
iniciarSesionSegura();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

// Obtener ID del certificado
$certificado_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$certificado_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID de certificado requerido']);
    exit();
}

try {
    // Obtener datos del certificado
    $stmt = $pdo->prepare("
        SELECT c.*, u.nombre, u.apellido, u.cedula, cp.nombre_curso, cp.fecha_inicio, cp.fecha_fin, cp.dias_clase, cp.hora_clase, cp.categoria,
               CONCAT(e.nombre, ' ', e.apellido) as nombre_profesor
        FROM certificados c
        JOIN usuarios u ON c.usuario_id = u.id
        JOIN curso_promocion cp ON c.curso_promocion_id = cp.id
        JOIN empleados emp ON cp.profesor_id = emp.id
        JOIN usuarios e ON emp.usuario_id = e.id
        WHERE c.id = ? AND (c.usuario_id = ? OR EXISTS (
            SELECT 1 FROM empleados WHERE usuario_id = ? AND tipo = 'administrador'
        ))
    ");
    $stmt->execute([$certificado_id, $_SESSION['usuario_id'], $_SESSION['usuario_id']]);
    $certificado = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$certificado) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Certificado no encontrado']);
        exit();
    }

    // Obtener plantilla de certificado
    $stmt = $pdo->prepare("SELECT * FROM plantilla_certificado WHERE activa = 1 LIMIT 1");
    $stmt->execute();
    $plantilla = $stmt->fetch(PDO::FETCH_ASSOC);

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
    } else {
        $plantilla_default = $plantilla;
    }

    // Generar HTML del certificado
    $html = generarHTMLCertificado($certificado, $plantilla_default);

    // Configurar headers para descarga
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: inline; filename="certificado_' . $certificado['codigo_certificado'] . '.html"');
    
    echo $html;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al generar certificado: ' . $e->getMessage()]);
}

function generarHTMLCertificado($certificado, $plantilla) {
    $fecha_emision = date('d/m/Y', strtotime($certificado['fecha_emision']));
    $fecha_inicio = date('d/m/Y', strtotime($certificado['fecha_inicio']));
    $fecha_fin = date('d/m/Y', strtotime($certificado['fecha_fin']));
    
    return "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Certificado - {$certificado['nombre_curso']}</title>
        <style>
            @page {
                size: A4 landscape;
                margin: 0;
            }
            
            body {
                font-family: {$plantilla['fuente_contenido']}, sans-serif;
                margin: 0;
                padding: 40px;
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .certificado {
                background: white;
                border: 8px solid {$plantilla['color_principal']};
                border-radius: 20px;
                padding: 60px;
                max-width: 1000px;
                width: 100%;
                box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                position: relative;
                text-align: center;
            }
            
            .logo {
                max-width: 150px;
                margin-bottom: 30px;
            }
            
            .titulo {
                font-family: {$plantilla['fuente_titulo']}, serif;
                font-size: {$plantilla['tamaño_titulo']};
                font-weight: bold;
                color: {$plantilla['color_principal']};
                margin-bottom: 20px;
                text-transform: uppercase;
                letter-spacing: 2px;
            }
            
            .subtitulo {
                font-size: 24px;
                color: {$plantilla['color_secundario']};
                margin-bottom: 40px;
                font-style: italic;
            }
            
            .contenido {
                font-size: {$plantilla['tamaño_contenido']};
                line-height: 1.8;
                margin-bottom: 40px;
                color: #333;
            }
            
            .nombre-estudiante {
                font-size: 28px;
                font-weight: bold;
                color: {$plantilla['color_principal']};
                margin: 20px 0;
                text-decoration: underline;
            }
            
            .curso-info {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 10px;
                margin: 30px 0;
                border-left: 5px solid {$plantilla['color_secundario']};
            }
            
            .curso-nombre {
                font-size: 22px;
                font-weight: bold;
                color: {$plantilla['color_principal']};
                margin-bottom: 10px;
            }
            
            .curso-details {
                font-size: 16px;
                color: #666;
                line-height: 1.6;
            }
            
            .firmas {
                display: flex;
                justify-content: space-between;
                margin-top: 60px;
                padding-top: 40px;
                border-top: 2px solid #eee;
            }
            
            .firma {
                text-align: center;
                width: 45%;
            }
            
            .firma-line {
                border-bottom: 2px solid {$plantilla['color_principal']};
                width: 200px;
                margin: 0 auto 10px;
                height: 50px;
            }
            
            .firma-texto {
                font-size: 14px;
                color: #666;
                font-weight: bold;
            }
            
            .codigo {
                position: absolute;
                bottom: 20px;
                right: 20px;
                font-size: 12px;
                color: #999;
                background: #f0f0f0;
                padding: 5px 10px;
                border-radius: 5px;
            }
            
            .fecha {
                position: absolute;
                bottom: 20px;
                left: 20px;
                font-size: 14px;
                color: #666;
            }
            
            .decoracion {
                position: absolute;
                top: 20px;
                left: 20px;
                width: 50px;
                height: 50px;
                border: 3px solid {$plantilla['color_secundario']};
                border-radius: 50%;
                opacity: 0.3;
            }
            
            .decoracion:nth-child(2) {
                top: 20px;
                right: 20px;
            }
            
            .decoracion:nth-child(3) {
                bottom: 20px;
                left: 20px;
            }
            
            .decoracion:nth-child(4) {
                bottom: 20px;
                right: 20px;
            }
            
            @media print {
                body {
                    background: white;
                }
                
                .certificado {
                    box-shadow: none;
                    border: 3px solid {$plantilla['color_principal']};
                }
            }
        </style>
    </head>
    <body>
        <div class='certificado'>
            <div class='decoracion'></div>
            <div class='decoracion'></div>
            <div class='decoracion'></div>
            <div class='decoracion'></div>
            
            <img src='{$plantilla['logo_url']}' alt='Logo IMAF' class='logo' onerror='this.style.display=\"none\"'>
            
            <h1 class='titulo'>{$plantilla['titulo']}</h1>
            
            <p class='subtitulo'>{$plantilla['subtitulo']}</p>
            
            <div class='contenido'>
                <div class='nombre-estudiante'>{$certificado['nombre']} {$certificado['apellido']}</div>
                
                <p>{$plantilla['contenido']}</p>
                
                <div class='curso-info'>
                    <div class='curso-nombre'>{$certificado['nombre_curso']}</div>
                    <div class='curso-details'>
                        <strong>Categoría:</strong> {$certificado['categoria']}<br>
                        <strong>Período:</strong> {$fecha_inicio} al {$fecha_fin}<br>
                        <strong>Horario:</strong> {$certificado['dias_clase']} - {$certificado['hora_clase']}<br>
                        <strong>Profesor:</strong> {$certificado['nombre_profesor']}<br>
                        <strong>Calificación:</strong> {$certificado['calificacion_final']}/100
                    </div>
                </div>
            </div>
            
            <div class='firmas'>
                <div class='firma'>
                    <div class='firma-line'></div>
                    <div class='firma-texto'>{$plantilla['firma_director']}</div>
                </div>
                <div class='firma'>
                    <div class='firma-line'></div>
                    <div class='firma-texto'>{$plantilla['firma_profesor']}</div>
                </div>
            </div>
            
            <div class='codigo'>
                <strong>{$plantilla['codigo_certificado']}:</strong> {$certificado['codigo_certificado']}
            </div>
            
            <div class='fecha'>
                <strong>{$plantilla['fecha_emision']}:</strong> {$fecha_emision}
            </div>
        </div>
        
        <script>
            // Auto-imprimir después de cargar
            window.onload = function() {
                setTimeout(function() {
                    window.print();
                }, 1000);
            };
        </script>
    </body>
    </html>";
}
?>
