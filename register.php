<?php
require_once __DIR__ . '/backend/config.php';
$municipiosOptions = [];
try {
    $pdo = getDBConnection();
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT nombre FROM municipios WHERE estado = 'activo' ORDER BY nombre");
        $stmt->execute();
        $municipiosOptions = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
} catch (Exception $e) {
    // Silenciar errores en el register público, pero puedes loguearlos si quieres
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - IMAF</title>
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
        
        .register-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
        }
        
        .register-form {
            padding: 3rem;
        }
        
        .register-image {
            background: linear-gradient(45deg, #321fdb, #2eb85c);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 3rem;
        }
        
        .register-image h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .register-image p {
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
        
        .btn-register {
            background: linear-gradient(45deg, #321fdb, #2eb85c);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(50, 31, 219, 0.4);
        }
        
        .alert {
            border-radius: 10px;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
        }
        
        .required {
            color: #dc3545;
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
        
        .form-step {
            display: none;
        }
        
        .form-step.active {
            display: block;
        }
        
        .validation-message {
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .validation-message.valid {
            color: #2eb85c;
        }
        
        .validation-message.invalid {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="row g-0">
                <div class="col-md-6">
                    <div class="register-image">
                        <div class="text-center">
                            <i class="bi bi-person-plus" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                            <h2>IMAF</h2>
                            <p>Instituto de Enseñanza</p>
                            <p>Únete a nuestra comunidad de aprendizaje</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="register-form">
                        <div class="text-center mb-4">
                            <h3>Registro de Estudiante</h3>
                            <p class="text-muted">Crea tu cuenta para acceder a nuestros cursos</p>
                        </div>

                        <!-- Indicador de pasos -->
                        <div class="step-indicator">
                            <div class="step active" id="step-1">1</div>
                            <div class="step-connector" id="connector-1"></div>
                            <div class="step" id="step-2">2</div>
                            <div class="step-connector" id="connector-2"></div>
                            <div class="step" id="step-3">3</div>
                        </div>

                        <div id="alert-container"></div>

                        <form id="registerForm">
                            <!-- Paso 1: Información Personal -->
                            <div class="form-step active" id="step-personal">
                                <h5 class="mb-3"><i class="bi bi-person me-2"></i>Información Personal</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="cedula" class="form-label">Cédula <span class="required">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                            <input type="text" class="form-control" id="cedula" name="cedula" placeholder="Ej: 12345678" required>
                                        </div>
                                        <div class="validation-message" id="cedula-validation"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento <span class="required">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="nombre" class="form-label">Nombre <span class="required">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Tu nombre" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="apellido" class="form-label">Apellido <span class="required">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Tu apellido" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary btn-register" onclick="nextStep()">
                                        Siguiente <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Paso 2: Información de Contacto -->
                            <div class="form-step" id="step-contact">
                                <h5 class="mb-3"><i class="bi bi-telephone me-2"></i>Información de Contacto</h5>
                                
                                <div class="mb-3">
                                    <label for="correo" class="form-label">Correo Electrónico <span class="required">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" class="form-control" id="correo" name="correo" placeholder="tu@email.com" required>
                                    </div>
                                    <div class="validation-message" id="correo-validation"></div>
                                </div>

                                <div class="mb-3">
                                    <label for="telefono" class="form-label">Teléfono <span class="required">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                        <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Ej: 0412-1234567" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="municipio" class="form-label">Municipio <span class="required">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                        <select class="form-control" id="municipio" name="municipio" required>
                                            <option value="">Selecciona tu municipio</option>
                                            <?php foreach ($municipiosOptions as $mun): ?>
                                                <option value="<?php echo htmlspecialchars($mun, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($mun, ENT_QUOTES, 'UTF-8'); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="direccion" class="form-label">Dirección <span class="required">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-house"></i></span>
                                        <textarea class="form-control" id="direccion" name="direccion" rows="3" placeholder="Tu dirección completa" required></textarea>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary" onclick="prevStep()">
                                        <i class="bi bi-arrow-left me-2"></i>Anterior
                                    </button>
                                    <button type="button" class="btn btn-primary btn-register" onclick="nextStep()">
                                        Siguiente <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Paso 3: Seguridad -->
                            <div class="form-step" id="step-security">
                                <h5 class="mb-3"><i class="bi bi-shield-lock me-2"></i>Seguridad</h5>
                                
                                <div class="mb-3">
                                    <label for="contraseña" class="form-label">Contraseña <span class="required">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="contraseña" name="contraseña" placeholder="Mínimo 6 caracteres" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('contraseña')">
                                            <i class="bi bi-eye" id="passwordToggleIcon"></i>
                                        </button>
                                    </div>
                                    <div class="validation-message" id="contraseña-validation"></div>
                                </div>

                                <div class="mb-3">
                                    <label for="confirmar_contraseña" class="form-label">Confirmar Contraseña <span class="required">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                        <input type="password" class="form-control" id="confirmar_contraseña" name="confirmar_contraseña" placeholder="Repite tu contraseña" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirmar_contraseña')">
                                            <i class="bi bi-eye" id="confirmPasswordToggleIcon"></i>
                                        </button>
                                    </div>
                                    <div class="validation-message" id="confirmar_contraseña-validation"></div>
                                </div>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="acepto_terminos" required>
                                    <label class="form-check-label" for="acepto_terminos">
                                        Acepto los <a href="#" onclick="mostrarTerminos()">términos y condiciones</a> <span class="required">*</span>
                                    </label>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary" onclick="prevStep()">
                                        <i class="bi bi-arrow-left me-2"></i>Anterior
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-register">
                                        <i class="bi bi-person-plus me-2"></i>Registrarse
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentStep = 1;
        const totalSteps = 3;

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

        // Función para cambiar de paso
        function nextStep() {
            if (validarPasoActual()) {
                if (currentStep < totalSteps) {
                    currentStep++;
                    actualizarPasos();
                }
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                actualizarPasos();
            }
        }

        // Función para actualizar la visualización de pasos
        function actualizarPasos() {
            // Ocultar todos los pasos
            document.querySelectorAll('.form-step').forEach(step => {
                step.classList.remove('active');
            });

            // Mostrar paso actual
            document.getElementById(`step-${currentStep === 1 ? 'personal' : currentStep === 2 ? 'contact' : 'security'}`).classList.add('active');

            // Actualizar indicadores
            for (let i = 1; i <= totalSteps; i++) {
                const stepElement = document.getElementById(`step-${i}`);
                const connectorElement = document.getElementById(`connector-${i}`);
                
                if (i < currentStep) {
                    stepElement.classList.remove('active');
                    stepElement.classList.add('completed');
                    if (connectorElement) {
                        connectorElement.classList.add('completed');
                    }
                } else if (i === currentStep) {
                    stepElement.classList.remove('completed');
                    stepElement.classList.add('active');
                } else {
                    stepElement.classList.remove('active', 'completed');
                    if (connectorElement) {
                        connectorElement.classList.remove('completed');
                    }
                }
            }
        }

        // Función para validar paso actual
        function validarPasoActual() {
            const pasoActual = document.querySelector('.form-step.active');
            const camposRequeridos = pasoActual.querySelectorAll('[required]');
            let valido = true;

            camposRequeridos.forEach(campo => {
                if (!campo.value.trim()) {
                    campo.classList.add('is-invalid');
                    valido = false;
                } else {
                    campo.classList.remove('is-invalid');
                }
            });

            // Validaciones específicas por paso
            if (currentStep === 1) {
                valido = validarCedula() && valido;
            } else if (currentStep === 2) {
                valido = validarCorreo() && valido;
            } else if (currentStep === 3) {
                valido = validarContraseñas() && valido;
            }

            return valido;
        }

        // Función para validar cédula
        function validarCedula() {
            const cedula = document.getElementById('cedula').value;
            const validationDiv = document.getElementById('cedula-validation');
            
            if (!cedula) {
                validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> La cédula es requerida';
                validationDiv.className = 'validation-message invalid';
                return false;
            }

            // Validar formato de cédula venezolana
            if (!/^[0-9]{7,8}$/.test(cedula)) {
                validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Formato de cédula inválido (7-8 dígitos)';
                validationDiv.className = 'validation-message invalid';
                return false;
            }

            // Verificar disponibilidad
            verificarDisponibilidadCedula(cedula);
            return true;
        }

        // Función para validar correo
        function validarCorreo() {
            const correo = document.getElementById('correo').value;
            const validationDiv = document.getElementById('correo-validation');
            
            if (!correo) {
                validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> El correo es requerido';
                validationDiv.className = 'validation-message invalid';
                return false;
            }

            // Validar formato de email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(correo)) {
                validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Formato de correo inválido';
                validationDiv.className = 'validation-message invalid';
                return false;
            }

            // Verificar disponibilidad
            verificarDisponibilidadCorreo(correo);
            return true;
        }

        // Función para validar contraseñas
        function validarContraseñas() {
            const contraseña = document.getElementById('contraseña').value;
            const confirmarContraseña = document.getElementById('confirmar_contraseña').value;
            const contraseñaValidation = document.getElementById('contraseña-validation');
            const confirmarValidation = document.getElementById('confirmar_contraseña-validation');
            
            let valido = true;

            // Validar contraseña
            if (!contraseña) {
                contraseñaValidation.innerHTML = '<i class="bi bi-exclamation-circle"></i> La contraseña es requerida';
                contraseñaValidation.className = 'validation-message invalid';
                valido = false;
            } else if (contraseña.length < 6) {
                contraseñaValidation.innerHTML = '<i class="bi bi-exclamation-circle"></i> La contraseña debe tener al menos 6 caracteres';
                contraseñaValidation.className = 'validation-message invalid';
                valido = false;
            } else {
                contraseñaValidation.innerHTML = '<i class="bi bi-check-circle"></i> Contraseña válida';
                contraseñaValidation.className = 'validation-message valid';
            }

            // Validar confirmación
            if (!confirmarContraseña) {
                confirmarValidation.innerHTML = '<i class="bi bi-exclamation-circle"></i> Confirma tu contraseña';
                confirmarValidation.className = 'validation-message invalid';
                valido = false;
            } else if (contraseña !== confirmarContraseña) {
                confirmarValidation.innerHTML = '<i class="bi bi-exclamation-circle"></i> Las contraseñas no coinciden';
                confirmarValidation.className = 'validation-message invalid';
                valido = false;
            } else {
                confirmarValidation.innerHTML = '<i class="bi bi-check-circle"></i> Contraseñas coinciden';
                confirmarValidation.className = 'validation-message valid';
            }

            return valido;
        }

        // Función para verificar disponibilidad de cédula
        async function verificarDisponibilidadCedula(cedula) {
            try {
                const response = await fetch(`backend/api.php?action=verificar_cedula&cedula=${encodeURIComponent(cedula)}`);
                const result = await response.json();
                
                const validationDiv = document.getElementById('cedula-validation');
                
                if (result.success) {
                    if (result.disponible) {
                        validationDiv.innerHTML = '<i class="bi bi-check-circle"></i> Cédula disponible';
                        validationDiv.className = 'validation-message valid';
                    } else {
                        validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Esta cédula ya está registrada';
                        validationDiv.className = 'validation-message invalid';
                    }
                }
            } catch (error) {
                console.error('Error al verificar cédula:', error);
            }
        }

        // Función para verificar disponibilidad de correo
        async function verificarDisponibilidadCorreo(correo) {
            try {
                const response = await fetch(`backend/api.php?action=verificar_email&email=${encodeURIComponent(correo)}`);
                const result = await response.json();
                
                const validationDiv = document.getElementById('correo-validation');
                
                if (result.success) {
                    if (result.disponible) {
                        validationDiv.innerHTML = '<i class="bi bi-check-circle"></i> Correo disponible';
                        validationDiv.className = 'validation-message valid';
                    } else {
                        validationDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Este correo ya está registrado';
                        validationDiv.className = 'validation-message invalid';
                    }
                }
            } catch (error) {
                console.error('Error al verificar correo:', error);
            }
        }

        // Función para alternar visibilidad de contraseña
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleIcon = document.getElementById(fieldId === 'contraseña' ? 'passwordToggleIcon' : 'confirmPasswordToggleIcon');
            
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
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (!validarPasoActual()) {
                mostrarAlerta('Por favor, completa todos los campos requeridos');
                return;
            }

            // Verificar términos y condiciones
            if (!document.getElementById('acepto_terminos').checked) {
                mostrarAlerta('Debes aceptar los términos y condiciones');
                return;
            }

            // Recopilar datos del formulario
            const formData = {
                cedula: document.getElementById('cedula').value,
                nombre: document.getElementById('nombre').value,
                apellido: document.getElementById('apellido').value,
                contraseña: document.getElementById('contraseña').value,
                correo: document.getElementById('correo').value,
                telefono: document.getElementById('telefono').value,
                direccion: document.getElementById('direccion').value,
                municipio: document.getElementById('municipio').value,
                fecha_nacimiento: document.getElementById('fecha_nacimiento').value
            };

            // Mostrar indicador de carga
            const submitBtn = document.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Registrando...';
            submitBtn.disabled = true;

            try {
                const result = await apiRequest('register', 'POST', formData);

                if (result.success) {
                    mostrarAlerta('¡Registro exitoso! Tu cuenta ha sido creada. Ya puedes iniciar sesión.', 'success');
                    
                    // Limpiar formulario
                    document.getElementById('registerForm').reset();
                    currentStep = 1;
                    actualizarPasos();
                    
                    // Redirigir al login después de 3 segundos
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 3000);
                } else {
                    mostrarAlerta(result.message);
                }
            } catch (error) {
                mostrarAlerta('Error al registrar usuario. Inténtalo de nuevo.');
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });

        // Validación en tiempo real
        document.getElementById('cedula').addEventListener('blur', function() {
            if (this.value) {
                validarCedula();
            }
        });

        document.getElementById('correo').addEventListener('blur', function() {
            if (this.value) {
                validarCorreo();
            }
        });

        document.getElementById('contraseña').addEventListener('input', function() {
            if (this.value && document.getElementById('confirmar_contraseña').value) {
                validarContraseñas();
            }
        });

        document.getElementById('confirmar_contraseña').addEventListener('input', function() {
            if (this.value && document.getElementById('contraseña').value) {
                validarContraseñas();
            }
        });

        // Función para mostrar términos y condiciones (simulada)
        function mostrarTerminos() {
            alert('Términos y condiciones:\n\n1. El usuario se compromete a usar la plataforma de manera responsable.\n2. Los datos personales serán protegidos según nuestra política de privacidad.\n3. El usuario puede cancelar su cuenta en cualquier momento.\n4. IMAF se reserva el derecho de suspender cuentas que violen las reglas.\n\nAl registrarte, aceptas estos términos.');
        }

        // Inicializar
        document.addEventListener('DOMContentLoaded', function() {
            actualizarPasos();
        });
    </script>
</body>
</html>
