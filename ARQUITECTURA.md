# Arquitectura y Principios SOLID

## Descripción General

Esta aplicación implementa una arquitectura **MVC (Model-View-Controller)** con PHP puro, siguiendo principios SOLID y mejores prácticas de seguridad.

## Componentes Principales

### 1. Capa de Configuración (`config/`)

#### `config.php`
- Carga variables de entorno desde `.env`
- Define constantes globales (BD, URLs, rutas)
- Inicializa sesión con seguridad
- Configura manejo de errores

#### `Database.php`
- **Patrón Singleton**: Una única instancia de conexión
- Usa **PDO** con prepared statements
- Encapsula toda lógica de conexión

### 2. Capa de Modelos (`models/`)

Cada modelo maneja **una responsabilidad específica** (Single Responsibility Principle):

#### `Usuario.php`
```php
- crear()              // Registrar usuario
- autenticar()         // Login
- obtenerPorEmail()    // Búsqueda por email
- obtenerPorId()       // Búsqueda por ID
- existeEmail()        // Validar email único
- logout()             // Cerrar sesión
```

#### `Propietario.php`
```php
- crear()              // Crear propietario
- obtenerTodos()       // Listar
- obtenerPorId()       // Buscar por ID
- actualizar()         // Editar
- desactivar()         // Soft delete
- existeEmail()        // Validar email único
```

#### `Mascota.php` y `Consulta.php`
- Mismos métodos que Propietario
- Relaciones con foreign keys
- Validaciones de referencia

### 3. Capa de Controladores (`controllers/`)

Orquesta la lógica entre modelos y vistas:

#### `AuthController`
- `loginForm()` / `login()`
- `registerForm()` / `register()`
- `logout()`

#### `PropietarioController`, `MascotaController`, `ConsultaController`
- `listar()` - GET: mostrar lista
- `crearForm()` - GET: mostrar formulario
- `crear()` - POST: procesar creación
- `editarForm()` - GET: mostrar formulario con datos
- `actualizar()` - POST: procesar edición
- `desactivar()` - POST: soft delete

### 4. Capa de Vistas (`views/`)

Templates HTML5 con Materialize CSS:

```
views/
├── layout.php              # Template principal (navegación, footer)
├── dashboard.php           # Dashboard principal
├── auth/
│   ├── login.php
│   └── register.php
├── propietarios/
│   ├── listar.php
│   ├── crear.php
│   └── editar.php
├── mascotas/
│   ├── listar.php
│   ├── crear.php
│   └── editar.php
└── consultas/
    ├── listar.php
    ├── crear.php
    ├── editar.php
    └── ver.php
```

### 5. Router (`public/index.php`)

Enrutador simple basado en parámetros GET:

```php
?route=propietarios&action=crear
```

- `route`: módulo (propietarios, mascotas, etc.)
- `action`: acción (crear, editar, listar, etc.)

### 6. Utilidades (`src/helpers.php`)

Funciones auxiliares reutilizables:

```php
// Seguridad
escape()                // XSS prevention
sanitize()              // Limpieza de datos
hashPassword()          // BCrypt hashing
verifyPassword()        // BCrypt verify

// Validación
validateEmail()         // Email validation
validatePassword()      // Password requirements
validateCSRFToken()     // CSRF protection

// Sesión
isAuthenticated()       // Verificar login
getAuthUser()           // Obtener usuario actual
setFlash()              // Guardar mensaje
getFlash()              // Recuperar y limpiar

// URL
redirect()              // Redirección segura
getPost()               // POST con sanitización
getGet()                // GET con sanitización

// Formato
formatDate()            // Formato de fecha
formatMoney()           // Formato monetario
generateCSRFToken()     // Generar token CSRF
```

## Principios SOLID Implementados

### 1. Single Responsibility Principle (SRP)

Cada clase tiene **una única razón para cambiar**:

```php
// ✅ Correcto: Responsabilidades separadas
class Usuario {
    // Solo autenticación y datos de usuario
}

class PropietarioController {
    // Solo orquestra propietarios
}

// ❌ Incorrecto: Múltiples responsabilidades
class Aplicacion {
    // Autenticación, propietarios, BD, etc.
}
```

### 2. Open/Closed Principle (OCP)

Código **abierto a extensión, cerrado a modificación**:

```php
// ✅ Fácil de extender sin cambiar código existente
class MedicamentoController extends BaseController {
    // Nuevas funcionalidades sin modificar existentes
}
```

### 3. Liskov Substitution Principle (LSP)

Interfaz consistente entre modelos:

```php
// Todos los modelos comparten la misma estructura de métodos
public function crear(array $datos): array
public function obtenerTodos(): array
public function obtenerPorId(int $id): ?array
public function actualizar(int $id, array $datos): array
public function desactivar(int $id): array
```

### 4. Interface Segregation Principle (ISP)

Métodos específicos en helpers según su propósito:

```php
// Validación
validateEmail()
validatePassword()

// Seguridad
hashPassword()
verifyPassword()

// Sesión
isAuthenticated()
setFlash()
```

### 5. Dependency Inversion Principle (DIP)

Dependencias inyectadas hacia abstracciones:

```php
class Usuario {
    private Database $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
}
```

## Flujo de Ejecución

### Crear Propietario

```
1. Usuario accede: /veterinaria/public/?route=propietarios&action=crear
2. index.php -> enrutador
3. route=propietarios, action=crear
4. PropietarioController->crearForm()
5. Carga vista: views/propietarios/crear.php
6. Usuario llena formulario y envía
7. index.php recibe route=propietarios, action=crear_process
8. PropietarioController->crear()
9. Valida CSRF token
10. Llama Propietario->crear($datos)
11. Modelo valida y ejecuta INSERT con prepared statement
12. Redirige con flash message
```

## Seguridad en Capas

### 1. Frontend (HTML5)
- Validación de tipos: `type="email"`, `type="number"`
- Atributos: `required`, `maxlength`, `pattern`
- CSRF token en todos los formularios

### 2. Backend (PHP)

```php
// Validación
if (!validateEmail($email)) {
    return ['success' => false];
}

// Sanitización
$nombre = sanitize($datos['nombre']);

// Prepared statements
$sql = "INSERT INTO propietario (nombre) VALUES (:nombre)";
$this->db->query($sql, [':nombre' => $nombre]);

// Hashing
$hash = hashPassword($password);

// CSRF
if (!validateCSRFToken($_POST['csrf_token'])) {
    redirect('login');
}
```

### 3. Base de Datos
- Constraints: FK, UNIQUE, NOT NULL
- Índices en columnas frecuentes
- Soft delete: `activo = 0` en lugar de DELETE

## Patrones Utilizados

### Singleton (Database)
```php
class Database {
    private static ?Database $instance = null;
    
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
}
```

### Repository (Modelos)
```php
class Usuario {
    public function obtenerPorEmail(string $email): ?array
    public function obtenerPorId(int $id): ?array
    public function crear(array $datos): array
}
```

### Template Engine (Views con layout)
```php
<?php $view = __FILE__; ob_start(); ?>
<!-- Contenido -->
<?php 
$content = ob_get_clean();
$view = VIEWS_PATH . 'layout.php';
include $view;
?>
```

## Validación de Datos

### Entrada (Input)
```
HTML5 validation → PHP sanitize() → PHP validateXXX() → Prepared statement
```

### Salida (Output)
```
BD → PHP escape() → HTML output
```

## Mejoras Futuras

### Corto Plazo
- Gestión de medicamentos (CRUD)
- Relación consulta-medicamento
- Búsqueda y filtros

### Mediano Plazo
- Sistema de reportes
- API REST
- Testing unitario (PHPUnit)
- Logging de acciones

### Largo Plazo
- Migrar a framework (Laravel, Symfony)
- WebSockets para notificaciones
- PWA (Progressive Web App)
- Docker para deployment

## Referencias

- [PHP PDO Documentation](https://www.php.net/manual/en/pdo.prepared-statements.php)
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [Materialize CSS](https://materializecss.com/)
