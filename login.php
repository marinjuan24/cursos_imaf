<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - IMAF</title>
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
        
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }
        
        .login-form {
            padding: 3rem;
        }
        
        .login-image {
            background: linear-gradient(45deg, #321fdb, #2eb85c);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 3rem;
        }
        
        .login-image h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .login-image p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #321fdb;
            box-shadow: 0 0 0 0.2rem rgba(50, 31, 219, 0.25);
        }
        
        .btn-login {
            background: linear-gradient(45deg, #321fdb, #2eb85c);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(50, 31, 219, 0.4);
        }
        
        .role-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .role-option {
            flex: 1;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .role-option.active {
            border-color: #321fdb;
            background-color: #f8f9ff;
        }
        
        .role-option i {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }
        
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="row g-0">
                <div class="col-md-6">
                    <div class="login-image">
                        <div class="text-center">
                            <i class="bi bi-mortarboard" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                            <h2>IMAF</h2>
                            <p>Instituto de Enseñanza</p>
                            <p>Gestiona tus cursos de forma eficiente</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="login-form">
                        <div class="text-center mb-4">
                            <h3>Iniciar Sesión</h3>
                            <p class="text-muted">Accede a tu panel de control</p>
                        </div>

                        <div id="alert-container"></div>

                        <form id="loginForm">
                            <div class="mb-3">
                                <label for="cedula" class="form-label">Cédula</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="cedula" placeholder="Ingresa tu cédula" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="contraseña" class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="contraseña" placeholder="Ingresa tu contraseña" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                                        <i class="bi bi-eye" id="passwordToggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">
                                    Recordarme
                                </label>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-login">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted">¿No tienes cuenta? <a href="/cursos-imaf/register.php" onclick="mostrarRegistro()">Regístrate aquí</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('contraseña');
            const toggleIcon = document.getElementById('passwordToggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }

        // Mostrar alerta
        function mostrarAlerta(mensaje, tipo = 'danger') {
            const alertContainer = document.getElementById('alert-container');
            alertContainer.innerHTML = `
                <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                    ${mensaje}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
        }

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

        // Manejar envío del formulario
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const cedula = document.getElementById('cedula').value;
            const contraseña = document.getElementById('contraseña').value;
            
            if (!cedula || !contraseña) {
                mostrarAlerta('Por favor, completa todos los campos');
                return;
            }

            // Mostrar indicador de carga
            const submitBtn = document.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Iniciando sesión...';
            submitBtn.disabled = true;

            try {
                const result = await apiRequest('login', 'POST', {
                    cedula: cedula,
                    contraseña: contraseña
                });

                if (result.success) {
                    // Redirigir según el rol detectado automáticamente
                    const rol = result.usuario.rol;
                    switch (rol) {
                        case 'administrador':
                            window.location.href = 'admin.php';
                            break;
                        case 'docente':
                            window.location.href = 'docente.php';
                            break;
                        case 'estudiante':
                            window.location.href = 'estudiante.php';
                            break;
                        case 'ambos':
                            // almacenar usuario temporal y redirigir a selección de rol
                            sessionStorage.setItem('temp_user_id', result.usuario.id);
                            window.location.href = 'backend/elegir_role.php';
                            break;
                        default:
                            mostrarAlerta('Tipo de usuario no reconocido');
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                    }
                } else {
                    mostrarAlerta(result.message);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            } catch (error) {
                mostrarAlerta('Error al iniciar sesión. Inténtalo de nuevo.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });

        // Mostrar formulario de registro (simulado)
      //  function mostrarRegistro() {
      //      alert('Funcionalidad de registro próximamente disponible');
      //  }

        // Datos de prueba para desarrollo
        document.addEventListener('DOMContentLoaded', function() {
            // Pre-llenar campos para pruebas
            document.getElementById('cedula').value = 'admin';
            document.getElementById('contraseña').value = 'admin';
        });
    </script>
</body>
</html>
