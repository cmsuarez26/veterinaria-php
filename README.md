# Sistema de Gestión Veterinaria

Aplicación web completa desarrollada en PHP puro, MySQL, HTML5 y Materialize CSS para la gestión de una clínica veterinaria.

## Características

- **Autenticación segura** con email y contraseña (BCrypt)
- **Gestión de propietarios** (CRUD)
- **Gestión de mascotas** (vinculadas a propietarios)
- **Gestión de consultas** veterinarias
- **Roles de usuario** (Admin, Veterinario)
- **Prepared statements** en todas las consultas (PDO)
- **CSRF Protection** en formularios
- **Diseño responsive** con Materialize CSS
- **Validación** frontend y backend
- **Arquitectura MVC** modular

## Estructura del Proyecto

```
veterinaria/
├── config/
│   ├── config.php          # Configuración general
│   └── Database.php        # Singleton de conexión PDO
├── models/
│   ├── Usuario.php         # Modelo de autenticación
│   ├── Propietario.php     # Modelo de propietarios
│   ├── Mascota.php         # Modelo de mascotas
│   └── Consulta.php        # Modelo de consultas
├── controllers/
│   ├── AuthController.php      # Autenticación
│   ├── PropietarioController.php
│   ├── MascotaController.php
│   └── ConsultaController.php
├── views/
│   ├── layout.php          # Template principal
│   ├── dashboard.php       # Dashboard
│   ├── auth/               # Vistas de autenticación
│   ├── propietarios/       # Vistas de propietarios
│   ├── mascotas/           # Vistas de mascotas
│   └── consultas/          # Vistas de consultas
├── public/
│   ├── index.php           # Punto de entrada (router)
│   └── .htaccess           # URL rewriting
├── src/
│   └── helpers.php         # Funciones auxiliares
├── .env                    # Variables de entorno
├── .env.example            # Ejemplo de .env
└── README.md               # Este archivo
```

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache con mod_rewrite habilitado
- XAMPP, WAMP o similar

## Instalación

### 1. Preparar la base de datos

Ejecuta el script SQL proporcionado para crear la estructura de la BD:

```sql
-- Importar el script create_tables.sql
```

Asegúrate de que tu BD `veterinaria` esté creada con todas las tablas.

### 2. Clonar o descargar el proyecto

Coloca la carpeta `veterinaria` en el directorio `htdocs` (XAMPP) o `www` (WAMP):

```
C:\xampp\htdocs\veterinaria\     (Windows)
/Applications/XAMPP/htdocs/veterinaria/  (Mac)
/var/www/html/veterinaria/       (Linux)
```

### 3. Configurar variables de entorno

Copia `.env.example` a `.env` y ajusta los valores:

```bash
cp .env.example .env
```

Edita `.env` con tus credenciales de BD:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=tu_contraseña
DB_NAME=veterinaria
DB_PORT=3306
```

### 4. Iniciar sesión

1. Abre tu navegador y ve a: `http://localhost/veterinaria/public/`
2. Serás redirigido al login
3. Las credenciales por defecto deben ser creadas a través del registro (requiere acceso a BD)

### 5. Crear usuario inicial (Admin)

Ejecuta esta query en MySQL para crear un usuario admin inicial:

```sql
INSERT INTO usuario (email, password, rol, activo)
VALUES ('admin@veterinaria.com', '$2y$12$...', 'admin', 1);
```

Para generar la contraseña hasheada, usa:

```php
<?php
echo password_hash('tu_contraseña', PASSWORD_BCRYPT, ['cost' => 12]);
?>
```

## Uso

### Login
- Accede con email y contraseña
- Las sesiones son seguras con tokens CSRF

### Dashboard
- Panel de bienvenida con acceso rápido a módulos
- Muestra el rol del usuario autenticado

### Propietarios
- Crear, editar, listar propietarios
- Email único por propietario
- Soft delete (desactivación)

### Mascotas
- Registrar mascotas vinculadas a propietarios
- Datos: nombre, especie, raza, fecha nacimiento
- Relación FK con propietarios

### Consultas
- Registrar consultas veterinarias
- Datos: fecha, motivo, diagnóstico, costo
- Relación con mascota y veterinario
- Ver detalles de cada consulta

## Seguridad

### Implementadas

- **Prepared Statements**: Todas las queries usan PDO prepared statements (previene SQL injection)
- **Password Hashing**: Contraseñas hasheadas con BCrypt (cost 12)
- **CSRF Protection**: Tokens CSRF en todos los formularios
- **Sanitización**: Datos sanitizados con `htmlspecialchars` y `filter_sanitize_string`
- **Validación**: Frontend (HTML5) y backend (PHP)
- **Sesiones Seguras**: Cookies HttpOnly, SameSite=Strict
- **Soft Delete**: Los registros se desactivan, no se eliminan

### Buenas Prácticas

- Separación de responsabilidades (MVC)
- Patrón Singleton para conexión BD
- Clases con responsabilidad única
- Reutilización de helpers
- Validación en capas

## Principios SOLID Aplicados

1. **Single Responsibility**: Cada clase tiene una responsabilidad única
   - Usuario: autenticación
   - Propietario: gestión de propietarios
   - Mascota: gestión de mascotas
   - Consulta: gestión de consultas

2. **Open/Closed**: Código abierto a extensión, cerrado a modificación
   - Modelos pueden extenderse sin cambiar código existente

3. **Liskov Substitution**: Interfaces consistentes
   - Todos los modelos siguen el mismo patrón

4. **Interface Segregation**: Interfaces específicas
   - Métodos en helpers específicos y reutilizables

5. **Dependency Inversion**: Dependencias inyectadas
   - Database como Singleton inyectado en modelos

## Configuración en XAMPP

### Habilitar mod_rewrite

1. Abre `C:\xampp\apache\conf\httpd.conf`
2. Busca `#LoadModule rewrite_module`
3. Quita el `#` al inicio: `LoadModule rewrite_module modules/mod_rewrite.so`
4. Reinicia Apache

### Configurar documentroot (opcional)

En `httpd.conf`, busca `DocumentRoot` y apunta a `htdocs/veterinaria/public/`

## Troubleshooting

### Error de conexión a BD
- Verifica que MySQL esté corriendo
- Revisa las credenciales en `.env`
- Asegúrate de que la BD `veterinaria` existe

### URLs no funcionan (404)
- Habilita mod_rewrite en Apache
- Verifica que AllowOverride esté en All en httpd.conf
- Reinicia Apache

### Sesión perdida
- Verifica permisos de carpetas
- Revisa `SESSION_LIFETIME` en `.env`

## Desarrollo Futuro

- [ ] Gestión de veterinarios (CRUD)
- [ ] Gestión de medicamentos (CRUD)
- [ ] Relación consulta-medicamento
- [ ] Reportes y estadísticas
- [ ] API REST
- [ ] Testing unitario

## Licencia

Proyecto educativo. Libre para usar y modificar.

## Autor

Desarrollado como aplicación de demostración de mejores prácticas en PHP.
