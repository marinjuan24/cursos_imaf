<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elegir Rol - IMAF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .role-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 800px;
            width: 100%;
            padding: 3rem;
        }
        
        .role-option {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1rem;
        }
        
        .role-option:hover {
            border-color: #321fdb;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(50, 31, 219, 0.2);
        }
        
        .role-option.selected {
            border-color: #321fdb;
            background-color: #f8f9ff;
        }
        
        .role-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #321fdb;
        }
        
        .role-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #495057;
        }
        
        .role-description {
            color: #6c757d;
            margin-bottom: 0;
        }
        
        .btn-continue {
            background: linear-gradient(45deg, #321fdb, #2eb85c);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-continue:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(50, 31, 219, 0.4);
        }
        
        .btn-continue:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="role-container">
            <div class="text-center mb-4">
                <h2>Elegir Rol de Acceso</h2>
                <p class="text-muted">Selecciona cómo quieres acceder al sistema</p>
            </div>

            <div id="alert-container"></div>

            <div class="row">
                <div class="col-md-6">
                    <div class="role-option" data-role="docente" onclick="seleccionarRol('docente')">
                        <i class="bi bi-person-workspace role-icon"></i>
                        <div class="role-title">Docente</div>
                        <div class="role-description">Accede como profesor para gestionar tus cursos y estudiantes</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="role-option" data-role="estudiante" onclick="seleccionarRol('estudiante')">
                        <i class="bi bi-mortarboard role-icon"></i>
                        <div class="role-title">Estudiante</div>
                        <div class="role-description">Accede como estudiante para ver tus cursos y certificados</div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="button" class="btn btn-primary btn-continue" id="btnContinuar" onclick="continuarConRol()" disabled>
                    <i class="bi bi-arrow-right me-2"></i>Continuar
                </button>
            </div>

            <div class="text-center mt-3">
                <a href="login.php" class="text-muted">Volver al login</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let rolSeleccionado = null;
        let usuarioId = null;

        // Función para mostrar alerta
        function mostrarAlerta(mensaje, tipo = 'danger') {
            const alertContainer = document.getElementById('alert-container');
            alertContainer.innerHTML = `
                <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                    ${mensaje}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
        }

        // Función para seleccionar rol
        function seleccionarRol(rol) {
            // Remover selección anterior
            document.querySelectorAll('.role-option').forEach(option => {
                option.classList.remove('selected');
            });

            // Seleccionar nuevo rol
            document.querySelector(`[data-role="${rol}"]`).classList.add('selected');
            rolSeleccionado = rol;

            // Habilitar botón continuar
            document.getElementById('btnContinuar').disabled = false;
        }

        // Función para continuar con el rol seleccionado
        function continuarConRol() {
            if (!rolSeleccionado) {
                mostrarAlerta('Por favor, selecciona un rol');
                return;
            }

            if (!usuarioId) {
                mostrarAlerta('Error: No se encontró información del usuario');
                return;
            }

            // Mostrar indicador de carga
            const btnContinuar = document.getElementById('btnContinuar');
            const originalText = btnContinuar.innerHTML;
            btnContinuar.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Iniciando sesión...';
            btnContinuar.disabled = true;

            try {
                // Crear sesión con el rol seleccionado
                fetch('backend/api.php?action=iniciar_sesion_rol', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        usuario_id: usuarioId,
                        rol: rolSeleccionado
                    })
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        // Redirigir según el rol
                        switch (rolSeleccionado) {
                            case 'docente':
                                window.location.href = 'docente.php';
                                break;
                            case 'estudiante':
                                window.location.href = 'estudiante.php';
                                break;
                            default:
                                mostrarAlerta('Rol no válido');
                                btnContinuar.innerHTML = originalText;
                                btnContinuar.disabled = false;
                        }
                    } else {
                        mostrarAlerta(result.message);
                        btnContinuar.innerHTML = originalText;
                        btnContinuar.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    mostrarAlerta('Error al iniciar sesión. Inténtalo de nuevo.');
                    btnContinuar.innerHTML = originalText;
                    btnContinuar.disabled = false;
                });
            } catch (error) {
                console.error('Error:', error);
                mostrarAlerta('Error al iniciar sesión. Inténtalo de nuevo.');
                btnContinuar.innerHTML = originalText;
                btnContinuar.disabled = false;
            }
        }

        // Inicializar
        document.addEventListener('DOMContentLoaded', function() {
            // Obtener ID del usuario desde sessionStorage
            usuarioId = sessionStorage.getItem('temp_user_id');
            
            if (!usuarioId) {
                mostrarAlerta('Error: No se encontró información del usuario. Por favor, inicia sesión nuevamente.');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 3000);
            }
        });
    </script>
</body>
</html>
