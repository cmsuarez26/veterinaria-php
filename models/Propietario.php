<?php

/**
 * Modelo Propietario - Gestión de propietarios
 */

class Propietario
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Crear nuevo propietario
     */
    public function crear(array $datos): array
    {
        // Validar datos requeridos
        $requiredFields = ['nombre', 'apellido', 'telefono', 'email'];
        foreach ($requiredFields as $field) {
            if (empty($datos[$field] ?? '')) {
                return ['success' => false, 'message' => "El campo $field es requerido"];
            }
        }

      
        if (!validateEmail($datos['email'])) {
            return ['success' => false, 'message' => 'Email inválido'];
        }

        if ($this->existeEmail($datos['email'])) {
            return ['success' => false, 'message' => 'El email ya está registrado'];
        }

        try {
            $sql = "INSERT INTO propietario (nombre, apellido, telefono, email, direccion, activo)
                    VALUES (:nombre, :apellido, :telefono, :email, :direccion, 1)";

            $this->db->query($sql, [
                ':nombre' => sanitize($datos['nombre']),
                ':apellido' => sanitize($datos['apellido']),
                ':telefono' => sanitize($datos['telefono']),
                ':email' => sanitize($datos['email']),
                ':direccion' => sanitize($datos['direccion'] ?? '')
            ]);

            return ['success' => true, 'message' => 'Propietario registrado exitosamente', 'id' => $this->db->lastInsertId()];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al registrar propietario'];
        }
    }

  
    public function obtenerPorId(int $id): ?array
    {
        $sql = "SELECT * FROM propietario WHERE id = :id AND activo = 1";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }

   
    public function obtenerTodos(): array
    {
        $sql = "SELECT * FROM propietario WHERE activo = 1 ORDER BY apellido, nombre ASC";
        return $this->db->fetchAll($sql);
    }

 
    public function actualizar(int $id, array $datos): array
    {
        try {
            $sql = "UPDATE propietario
                    SET nombre = :nombre,
                        apellido = :apellido,
                        telefono = :telefono,
                        email = :email,
                        direccion = :direccion
                    WHERE id = :id AND activo = 1";

            $this->db->query($sql, [
                ':id' => $id,
                ':nombre' => sanitize($datos['nombre'] ?? ''),
                ':apellido' => sanitize($datos['apellido'] ?? ''),
                ':telefono' => sanitize($datos['telefono'] ?? ''),
                ':email' => sanitize($datos['email'] ?? ''),
                ':direccion' => sanitize($datos['direccion'] ?? '')
            ]);

            return ['success' => true, 'message' => 'Propietario actualizado exitosamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al actualizar propietario'];
        }
    }

 
    public function desactivar(int $id): array
    {
        try {
            $sql = "UPDATE propietario SET activo = 0 WHERE id = :id";
            $this->db->query($sql, [':id' => $id]);
            return ['success' => true, 'message' => 'Propietario desactivado'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al desactivar propietario'];
        }
    }

   
    private function existeEmail(string $email): bool
    {
        $sql = "SELECT id FROM propietario WHERE email = :email AND activo = 1";
        return $this->db->fetchOne($sql, [':email' => $email]) !== null;
    }
}
