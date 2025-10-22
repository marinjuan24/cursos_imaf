# Sistema de Gestión de Cursos IMAF

Sistema completo de gestión de cursos para el Instituto de Enseñanza IMAF, desarrollado en PHP con MySQL.

## Características Principales

- **Gestión de Usuarios**: Administradores, docentes y estudiantes
- **Gestión de Cursos**: Cursos base y promociones específicas
- **Sistema de Inscripciones**: Con aprobación de administradores
- **Gestión de Certificados**: Generación automática de certificados
- **Sistema de Notificaciones**: Notificaciones en tiempo real
- **Múltiples Roles**: Usuarios pueden tener múltiples roles (docente y estudiante)
- **Interfaz Responsiva**: Diseño moderno y adaptable

## Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache/Nginx
- XAMPP (recomendado para desarrollo)

## Instalación

### 1. Clonar o Descargar el Proyecto

```bash
# Si tienes Git instalado
git clone [URL_DEL_REPOSITORIO]

# O descarga el ZIP y extrae en tu directorio web
```

### 2. Configurar Base de Datos

1. Abre phpMyAdmin o tu cliente MySQL
2. Crea una nueva base de datos llamada `cursos_imaf`
3. Importa el archivo `database.sql` que está en la raíz del proyecto
4. Verifica que todas las tablas se crearon correctamente

### 3. Configurar Conexión a Base de Datos

Edita el archivo `backend/config.php` y ajusta las credenciales si es necesario:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cursos_imaf');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Configurar Permisos de Archivos

Asegúrate de que las carpetas de uploads tengan permisos de escritura:

```bash
# En Linux/Mac
chmod 755 uploads/
chmod 755 uploads/cursos/
chmod 755 uploads/fotos_perfil/
chmod 755 uploads/comprobantes/
```

### 5. Acceder al Sistema

1. Abre tu navegador y ve a `http://localhost/cursos-imaf`
2. Usa las credenciales por defecto:
   - **Cédula**: `admin`
   - **Contraseña**: `admin`

## Estructura del Proyecto

```
cursos-imaf/
├── backend/
│   ├── config.php          # Configuración de la base de datos
│   ├── api.php             # API REST para todas las operaciones
│   └── elegir_role.php     # Página para elegir rol cuando hay múltiples
├── uploads/
│   ├── cursos/             # Imágenes de cursos
│   ├── fotos_perfil/       # Fotos de perfil de usuarios
│   └── comprobantes/       # Comprobantes de pago
├── admin.php               # Panel de administración
├── docente.php             # Panel de docente
├── estudiante.php          # Panel de estudiante
├── login.php               # Página de inicio de sesión
├── register.php            # Página de registro de estudiantes
├── database.sql            # Script de creación de base de datos
└── README.md              # Este archivo
```

## Funcionalidades por Rol

### Administrador
- Gestión completa de usuarios y roles
- Creación y gestión de cursos
- Aprobación/rechazo de inscripciones
- Gestión de certificados
- Estadísticas del sistema

### Docente
- Visualización de cursos asignados
- Gestión de estudiantes inscritos
- Calificación de participantes
- Generación de certificados

### Estudiante
- Registro en cursos disponibles
- Subida de comprobantes de pago
- Visualización de progreso
- Descarga de certificados

## Base de Datos

### Tablas Principales

- **usuarios**: Información básica de todos los usuarios
- **empleados**: Docentes y administradores
- **estudiantes**: Estudiantes registrados
- **curso_base**: Cursos base del sistema
- **curso_promocion**: Ediciones específicas de cursos
- **participantes**: Estudiantes inscritos en cursos
- **certificados**: Certificados generados
- **notificaciones**: Sistema de notificaciones

## API Endpoints

El sistema utiliza una API REST para todas las operaciones:

- `GET backend/api.php?action=obtener_cursos` - Obtener cursos
- `POST backend/api.php?action=crear_curso` - Crear curso
- `POST backend/api.php?action=inscribirse_curso` - Inscribirse en curso
- `POST backend/api.php?action=aprobar_inscripcion` - Aprobar inscripción
- Y muchos más...

## Municipios Soportados

El sistema incluye los siguientes municipios de Venezuela:
- San Felipe
- Independencia
- Cocorote
- Sucre
- La Trinidad
- Urachiche
- Nirgua
- Arístides Bastidas
- Bolívar
- Bruzual
- Manuel Monge
- José Antonio Páez
- Peña
- Veroes

## Categorías de Cursos

- Manualidades
- Belleza
- Salud
- Tecnología
- Gastronomía
- Arte
- Deportes
- Idiomas
- Otros

## Desarrollo

### Agregar Nuevas Funcionalidades

1. Agrega las funciones en `backend/api.php`
2. Actualiza el router de acciones
3. Modifica las interfaces correspondientes
4. Actualiza la base de datos si es necesario

### Personalización

- **Colores**: Modifica las variables CSS en `:root`
- **Logo**: Reemplaza las imágenes placeholder
- **Municipios**: Actualiza la constante `MUNICIPIOS` en `config.php`
- **Categorías**: Modifica `CATEGORIAS_CURSOS` en `config.php`

## Seguridad

- Contraseñas hasheadas con `password_hash()`
- Validación de entrada en todos los formularios
- Verificación de permisos en cada acción
- Tokens CSRF para formularios críticos
- Sanitización de datos de entrada

## Solución de Problemas

### Error de Conexión a Base de Datos
- Verifica que MySQL esté ejecutándose
- Confirma las credenciales en `config.php`
- Asegúrate de que la base de datos existe

### Error de Permisos de Archivos
- Verifica permisos de escritura en carpetas `uploads/`
- En Windows, ejecuta como administrador si es necesario

### Problemas de Sesión
- Verifica que las sesiones estén habilitadas en PHP
- Limpia cookies del navegador
- Revisa la configuración de `session_start()`

## Soporte

Para soporte técnico o reportar bugs, contacta al equipo de desarrollo.

## Licencia

Este proyecto está desarrollado para el Instituto de Enseñanza IMAF.

---

**Desarrollado con ❤️ para IMAF**
