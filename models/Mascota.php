<?php

/**
 * Modelo Mascota - Gestión de mascotas
 */

class Mascota
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Crear nueva mascota
     */
    public function crear(array $datos): array
    {
        // Validar datos requeridos
        if (empty($datos['nombre'] ?? '') || empty($datos['especie'] ?? '') || empty($datos['id_propietario'] ?? '')) {
            return ['success' => false, 'message' => 'Nombre, especie y propietario son requeridos'];
        }

        // Validar que propietario exista
        $propietario = $this->db->fetchOne(
            "SELECT id FROM propietario WHERE id = :id AND activo = 1",
            [':id' => $datos['id_propietario']]
        );

        if (!$propietario) {
            return ['success' => false, 'message' => 'Propietario no válido'];
        }

        try {
            $sql = "INSERT INTO mascota (nombre, especie, raza, fecha_nacimiento, id_propietario, activo)
                    VALUES (:nombre, :especie, :raza, :fecha_nacimiento, :id_propietario, 1)";

            $this->db->query($sql, [
                ':nombre' => sanitize($datos['nombre']),
                ':especie' => sanitize($datos['especie']),
                ':raza' => sanitize($datos['raza'] ?? ''),
                ':fecha_nacimiento' => $datos['fecha_nacimiento'] ?? null,
                ':id_propietario' => (int)$datos['id_propietario']
            ]);

            return ['success' => true, 'message' => 'Mascota registrada exitosamente', 'id' => $this->db->lastInsertId()];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al registrar mascota'];
        }
    }

   
    public function obtenerPorId(int $id): ?array
    {
        $sql = "SELECT m.*, p.nombre as propietario_nombre, p.apellido as propietario_apellido
                FROM mascota m
                LEFT JOIN propietario p ON m.id_propietario = p.id
                WHERE m.id = :id AND m.activo = 1";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }

   
    public function obtenerPorPropietario(int $idPropietario): array
    {
        $sql = "SELECT * FROM mascota
                WHERE id_propietario = :id_propietario AND activo = 1
                ORDER BY nombre ASC";
        return $this->db->fetchAll($sql, [':id_propietario' => $idPropietario]);
    }

  
    public function obtenerTodas(): array
    {
        $sql = "SELECT m.*, p.nombre as propietario_nombre, p.apellido as propietario_apellido
                FROM mascota m
                LEFT JOIN propietario p ON m.id_propietario = p.id
                WHERE m.activo = 1
                ORDER BY m.nombre ASC";
        return $this->db->fetchAll($sql);
    }

    public function actualizar(int $id, array $datos): array
    {
        try {
            $sql = "UPDATE mascota
                    SET nombre = :nombre,
                        especie = :especie,
                        raza = :raza,
                        fecha_nacimiento = :fecha_nacimiento
                    WHERE id = :id AND activo = 1";

            $this->db->query($sql, [
                ':id' => $id,
                ':nombre' => sanitize($datos['nombre'] ?? ''),
                ':especie' => sanitize($datos['especie'] ?? ''),
                ':raza' => sanitize($datos['raza'] ?? ''),
                ':fecha_nacimiento' => $datos['fecha_nacimiento'] ?? null
            ]);

            return ['success' => true, 'message' => 'Mascota actualizada exitosamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al actualizar mascota'];
        }
    }

    
 
    public function desactivar(int $id): array
    {
        try {
            $sql = "UPDATE mascota SET activo = 0 WHERE id = :id";
            $this->db->query($sql, [':id' => $id]);
            return ['success' => true, 'message' => 'Mascota desactivada'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al desactivar mascota'];
        }
    }
}
