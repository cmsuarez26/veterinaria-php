<?php

/**
 * Modelo Consulta - Gestión de consultas veterinarias
 */

class Consulta
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Crear nueva consulta
     */
    public function crear(array $datos): array
    {
        // Validar datos requeridos
        $required = ['fecha', 'motivo', 'costo', 'id_mascota', 'id_veterinario'];
        foreach ($required as $field) {
            if (empty($datos[$field] ?? '')) {
                return ['success' => false, 'message' => "El campo $field es requerido"];
            }
        }

        // Validar que mascota exista
        $mascota = $this->db->fetchOne(
            "SELECT id FROM mascota WHERE id = :id AND activo = 1",
            [':id' => $datos['id_mascota']]
        );

        if (!$mascota) {
            return ['success' => false, 'message' => 'Mascota no válida'];
        }

        // Validar que veterinario exista
        $veterinario = $this->db->fetchOne(
            "SELECT id FROM veterinario WHERE id = :id AND activo = 1",
            [':id' => $datos['id_veterinario']]
        );

        if (!$veterinario) {
            return ['success' => false, 'message' => 'Veterinario no válido'];
        }

        try {
            $sql = "INSERT INTO consulta (fecha, motivo, diagnostico, costo, id_mascota, id_veterinario, activo)
                    VALUES (:fecha, :motivo, :diagnostico, :costo, :id_mascota, :id_veterinario, 1)";

            $this->db->query($sql, [
                ':fecha' => $datos['fecha'],
                ':motivo' => sanitize($datos['motivo']),
                ':diagnostico' => sanitize($datos['diagnostico'] ?? ''),
                ':costo' => (float)$datos['costo'],
                ':id_mascota' => (int)$datos['id_mascota'],
                ':id_veterinario' => (int)$datos['id_veterinario']
            ]);

            return ['success' => true, 'message' => 'Consulta registrada exitosamente', 'id' => $this->db->lastInsertId()];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al registrar consulta'];
        }
    }

    /**
     * Obtener consulta por ID
     */
    public function obtenerPorId(int $id): ?array
    {
        $sql = "SELECT c.*,
                       m.nombre as mascota_nombre,
                       p.nombre as propietario_nombre,
                       p.apellido as propietario_apellido,
                       v.nombre as veterinario_nombre,
                       v.apellido as veterinario_apellido
                FROM consulta c
                LEFT JOIN mascota m ON c.id_mascota = m.id
                LEFT JOIN propietario p ON m.id_propietario = p.id
                LEFT JOIN veterinario v ON c.id_veterinario = v.id
                WHERE c.id = :id AND c.activo = 1";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }

    /**
     * Obtener todas las consultas
     */
    public function obtenerTodas(): array
    {
        $sql = "SELECT c.*,
                       m.nombre as mascota_nombre,
                       p.nombre as propietario_nombre,
                       p.apellido as propietario_apellido,
                       v.nombre as veterinario_nombre,
                       v.apellido as veterinario_apellido
                FROM consulta c
                LEFT JOIN mascota m ON c.id_mascota = m.id
                LEFT JOIN propietario p ON m.id_propietario = p.id
                LEFT JOIN veterinario v ON c.id_veterinario = v.id
                WHERE c.activo = 1
                ORDER BY c.fecha DESC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Obtener consultas por mascota
     */
    public function obtenerPorMascota(int $idMascota): array
    {
        $sql = "SELECT c.*,
                       v.nombre as veterinario_nombre,
                       v.apellido as veterinario_apellido
                FROM consulta c
                LEFT JOIN veterinario v ON c.id_veterinario = v.id
                WHERE c.id_mascota = :id_mascota AND c.activo = 1
                ORDER BY c.fecha DESC";
        return $this->db->fetchAll($sql, [':id_mascota' => $idMascota]);
    }

    /**
     * Obtener consultas por veterinario
     */
    public function obtenerPorVeterinario(int $idVeterinario): array
    {
        $sql = "SELECT c.*,
                       m.nombre as mascota_nombre,
                       p.nombre as propietario_nombre,
                       p.apellido as propietario_apellido
                FROM consulta c
                LEFT JOIN mascota m ON c.id_mascota = m.id
                LEFT JOIN propietario p ON m.id_propietario = p.id
                WHERE c.id_veterinario = :id_veterinario AND c.activo = 1
                ORDER BY c.fecha DESC";
        return $this->db->fetchAll($sql, [':id_veterinario' => $idVeterinario]);
    }

    /**
     * Actualizar consulta
     */
    public function actualizar(int $id, array $datos): array
    {
        try {
            $sql = "UPDATE consulta
                    SET motivo = :motivo,
                        diagnostico = :diagnostico,
                        costo = :costo
                    WHERE id = :id AND activo = 1";

            $this->db->query($sql, [
                ':id' => $id,
                ':motivo' => sanitize($datos['motivo'] ?? ''),
                ':diagnostico' => sanitize($datos['diagnostico'] ?? ''),
                ':costo' => (float)($datos['costo'] ?? 0)
            ]);

            return ['success' => true, 'message' => 'Consulta actualizada exitosamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al actualizar consulta'];
        }
    }

    /**
     * Desactivar consulta
     */
    public function desactivar(int $id): array
    {
        try {
            $sql = "UPDATE consulta SET activo = 0 WHERE id = :id";
            $this->db->query($sql, [':id' => $id]);
            return ['success' => true, 'message' => 'Consulta desactivada'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al desactivar consulta'];
        }
    }
}
