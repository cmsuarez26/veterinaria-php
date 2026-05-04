<?php

/**
 * Modelo Usuario - Gestión de autenticación y datos de usuario
 */

class Usuario
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Registrar nuevo usuario
     */
    public function crear(string $email, string $password, string $rol = 'veterinario'): array
    {
       
        if (!validateEmail($email)) {
            return ['success' => false, 'message' => 'Email inválido'];
        }

       
        if (!validatePassword($password)) {
            return ['success' => false, 'message' => 'La contraseña debe tener mínimo 6 caracteres'];
        }

       
        if ($this->existeEmail($email)) {
            return ['success' => false, 'message' => 'El email ya está registrado'];
        }

        try {
            $hashedPassword = hashPassword($password);

            $sql = "INSERT INTO usuario (email, password, rol, activo)
                    VALUES (:email, :password, :rol, 1)";

            $this->db->query($sql, [
                ':email' => $email,
                ':password' => $hashedPassword,
                ':rol' => $rol
            ]);

            return ['success' => true, 'message' => 'Usuario registrado exitosamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al registrar usuario'];
        }
    }

    /**
     * Autenticar usuario con email y contraseña
     */
    public function autenticar(string $email, string $password): array
    {
       
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Email y contraseña requeridos'];
        }

        
        $usuario = $this->obtenerPorEmail($email);

        if (!$usuario) {
            return ['success' => false, 'message' => 'Email o contraseña incorrectos'];
        }

       
        if (!$usuario['activo']) {
            return ['success' => false, 'message' => 'Usuario inactivo'];
        }

        
        if (!verifyPassword($password, $usuario['password'])) {
            return ['success' => false, 'message' => 'Email o contraseña incorrectos'];
        }

        // Guardar en sesión
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_email'] = $usuario['email'];
        $_SESSION['user_role'] = $usuario['rol'];

        return ['success' => true, 'message' => 'Autenticado exitosamente'];
    }

  
    public function obtenerPorEmail(string $email): ?array
    {
        $sql = "SELECT * FROM usuario WHERE email = :email AND activo = 1";
        return $this->db->fetchOne($sql, [':email' => $email]);
    }

  
    public function obtenerPorId(int $id): ?array
    {
        $sql = "SELECT * FROM usuario WHERE id = :id AND activo = 1";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }

    
    public function existeEmail(string $email): bool
    {
        $sql = "SELECT id FROM usuario WHERE email = :email";
        return $this->db->fetchOne($sql, [':email' => $email]) !== null;
    }

   
    public function logout(): void
    {
        session_destroy();
        redirect('login');
    }

   
    public function obtenerTodos(): array
    {
        $sql = "SELECT id, email, rol, activo, created_at FROM usuario WHERE activo = 1 ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }
}
