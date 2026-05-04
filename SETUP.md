# Guía de Configuración Rápida

## En XAMPP

### 1. Copia el proyecto

```
C:\xampp\htdocs\veterinaria\
```

### 2. Crea la base de datos

En phpMyAdmin:

1. Accede a `http://localhost/phpmyadmin`
2. Crea BD llamada `veterinaria`
3. Ejecuta el siguiente SQL:

```sql
CREATE DATABASE IF NOT EXISTS veterinaria;
USE veterinaria;

-- TABLA USUARIO (LOGIN)
CREATE TABLE IF NOT EXISTS usuario (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','veterinario') NOT NULL DEFAULT 'veterinario',
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- PROPIETARIO
CREATE TABLE IF NOT EXISTS propietario (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    direccion VARCHAR(255),
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- VETERINARIO
CREATE TABLE IF NOT EXISTS veterinario (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    id_usuario INT UNSIGNED,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_vet_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario(id)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- MASCOTA
CREATE TABLE IF NOT EXISTS mascota (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    especie VARCHAR(50) NOT NULL,
    raza VARCHAR(100),
    fecha_nacimiento DATE,
    id_propietario INT UNSIGNED NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_mascota_propietario
        FOREIGN KEY (id_propietario)
        REFERENCES propietario(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- CONSULTA
CREATE TABLE IF NOT EXISTS consulta (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    fecha DATETIME NOT NULL,
    motivo VARCHAR(255) NOT NULL,
    diagnostico TEXT,
    costo DECIMAL(10,2) NOT NULL,
    id_mascota INT UNSIGNED NOT NULL,
    id_veterinario INT UNSIGNED NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_consulta_mascota
        FOREIGN KEY (id_mascota)
        REFERENCES mascota(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_consulta_veterinario
        FOREIGN KEY (id_veterinario)
        REFERENCES veterinario(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- TRATAMIENTO
CREATE TABLE IF NOT EXISTS tratamiento (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    descripcion VARCHAR(255) NOT NULL,
    duracion_dias INT UNSIGNED NOT NULL,
    id_consulta INT UNSIGNED NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_tratamiento_consulta
        FOREIGN KEY (id_consulta)
        REFERENCES consulta(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- MEDICAMENTO
CREATE TABLE IF NOT EXISTS medicamento (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio_unitario DECIMAL(10,2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- TABLA PIVOTE CONSULTA-MEDICAMENTO
CREATE TABLE IF NOT EXISTS consulta_medicamento (
    id_consulta INT UNSIGNED NOT NULL,
    id_medicamento INT UNSIGNED NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    dosis VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_consulta, id_medicamento),
    CONSTRAINT fk_cm_consulta
        FOREIGN KEY (id_consulta)
        REFERENCES consulta(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_cm_medicamento
        FOREIGN KEY (id_medicamento)
        REFERENCES medicamento(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ÍNDICES
CREATE INDEX idx_mascota_propietario 
ON mascota(id_propietario);

CREATE INDEX idx_consulta_mascota 
ON consulta(id_mascota);

CREATE INDEX idx_consulta_veterinario 
ON consulta(id_veterinario);

-- INSERTAR USUARIO ADMIN DE PRUEBA
-- Contraseña: password
INSERT INTO usuario (email, password, rol, activo)
VALUES ('admin@veterinaria.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- INSERTAR VETERINARIOS DE PRUEBA
INSERT INTO veterinario (nombre, apellido, especialidad, telefono, email, id_usuario, activo)
VALUES 
('Juan', 'Pérez', 'Medicina General', '3001234567', 'juan@veterinaria.com', NULL, 1),
('María', 'García', 'Cirugía', '3109876543', 'maria@veterinaria.com', NULL, 1);

-- INSERTAR PROPIETARIOS DE PRUEBA
INSERT INTO propietario (nombre, apellido, telefono, email, direccion, activo)
VALUES 
('Carlos', 'López', '3115551234', 'carlos@email.com', 'Cra 10 # 50-30', 1),
('Ana', 'Martínez', '3125552345', 'ana@email.com', 'Cra 5 # 100-20', 1);

-- INSERTAR MASCOTAS DE PRUEBA
INSERT INTO mascota (nombre, especie, raza, fecha_nacimiento, id_propietario, activo)
VALUES 
('Toby', 'Perro', 'Golden Retriever', '2021-03-15', 1, 1),
('Misu', 'Gato', 'Persa', '2022-06-20', 2, 1);

-- INSERTAR CONSULTAS DE PRUEBA
INSERT INTO consulta (fecha, motivo, diagnostico, costo, id_mascota, id_veterinario, activo)
VALUES 
('2024-01-15 10:30:00', 'Revisión general', 'Mascota en buen estado', 50000.00, 1, 1, 1),
('2024-01-18 14:00:00', 'Vacunación', 'Vacuna aplicada correctamente', 35000.00, 2, 2, 1);
```

### 3. Configura el .env

Edita `.env` con tus credenciales:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=veterinaria
```

### 4. Accede a la aplicación

```
http://localhost/veterinaria/public/
```

**Credenciales de prueba:**
- Email: `admin@veterinaria.com`
- Contraseña: `password`

## Estructura de Carpetas Importante

```
veterinaria/
├── public/           ← Punto de acceso (index.php aquí)
├── views/            ← Templates HTML
├── models/           ← Lógica de datos
├── controllers/      ← Lógica de negocio
├── config/           ← Configuración
└── src/              ← Helpers
```

## Funcionamiento

1. **URL:** `http://localhost/veterinaria/public/?route=dashboard`
2. **Router:** `index.php` interpreta `route` y `action`
3. **Controller:** Ejecuta lógica
4. **Model:** Interactúa con BD
5. **View:** Renderiza HTML con Materialize CSS

## Notas de Seguridad

- Todas las contraseñas están hasheadas con BCrypt
- Prepared statements previenen SQL injection
- Tokens CSRF protegen formularios
- Sessions con HttpOnly cookies
- Validación frontend y backend

## Support

Si tienes problemas, verifica:
1. ✅ MySQL corriendo
2. ✅ mod_rewrite habilitado
3. ✅ Permisos de carpetas
4. ✅ Credenciales en .env
