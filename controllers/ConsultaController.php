<?php

/**
 * Controlador de Consultas
 */

class ConsultaController
{
    private Consulta $consultaModel;
    private Mascota $mascotaModel;
    private Database $db;

    public function __construct()
    {
        $this->consultaModel = new Consulta();
        $this->mascotaModel = new Mascota();
        $this->db = Database::getInstance();

        if (!isAuthenticated()) {
            redirect('login');
        }
    }

    /**
     * Listar consultas
     */
    public function listar(): void
    {
        $consultas = $this->consultaModel->obtenerTodas();
        $flash = getFlash();
        require VIEWS_PATH . 'consultas/listar.php';
    }

    /**
     * Mostrar formulario de creación
     */
    public function crearForm(): void
    {
        $mascotas = $this->mascotaModel->obtenerTodas();
        $veterinarios = $this->db->fetchAll(
            "SELECT id, CONCAT(nombre, ' ', apellido) as nombre FROM veterinario WHERE activo = 1 ORDER BY apellido, nombre"
        );
        $flash = getFlash();
        require VIEWS_PATH . 'consultas/crear.php';
    }

    /**
     * Procesar creación
     */
    public function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('consultas/crear');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('consultas/crear');
        }

        $datos = [
            'fecha' => getPost('fecha'),
            'motivo' => getPost('motivo'),
            'diagnostico' => getPost('diagnostico'),
            'costo' => getPost('costo'),
            'id_mascota' => getPost('id_mascota'),
            'id_veterinario' => getPost('id_veterinario')
        ];

        $result = $this->consultaModel->crear($datos);

        if ($result['success']) {
            setFlash('success', $result['message']);
            redirect('consultas');
        } else {
            setFlash('error', $result['message']);
            redirect('consultas/crear');
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editarForm(): void
    {
        $id = (int)getGet('id', 0);

        if ($id <= 0) {
            redirect('consultas');
        }

        $consulta = $this->consultaModel->obtenerPorId($id);

        if (!$consulta) {
            setFlash('error', 'Consulta no encontrada');
            redirect('consultas');
        }

        $mascotas = $this->mascotaModel->obtenerTodas();
        $veterinarios = $this->db->fetchAll(
            "SELECT id, CONCAT(nombre, ' ', apellido) as nombre FROM veterinario WHERE activo = 1 ORDER BY apellido, nombre"
        );
        $flash = getFlash();
        require VIEWS_PATH . 'consultas/editar.php';
    }

    /**
     * Procesar edición
     */
    public function actualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('consultas');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('consultas');
        }

        $id = (int)getPost('id', 0);

        if ($id <= 0) {
            redirect('consultas');
        }

        $datos = [
            'motivo' => getPost('motivo'),
            'diagnostico' => getPost('diagnostico'),
            'costo' => getPost('costo')
        ];

        $result = $this->consultaModel->actualizar($id, $datos);

        if ($result['success']) {
            setFlash('success', $result['message']);
            redirect('consultas');
        } else {
            setFlash('error', $result['message']);
            redirect('consultas/editar?id=' . $id);
        }
    }

    /**
     * Ver detalles de consulta
     */
    public function ver(): void
    {
        $id = (int)getGet('id', 0);

        if ($id <= 0) {
            redirect('consultas');
        }

        $consulta = $this->consultaModel->obtenerPorId($id);

        if (!$consulta) {
            setFlash('error', 'Consulta no encontrada');
            redirect('consultas');
        }

        require VIEWS_PATH . 'consultas/ver.php';
    }

    /**
     * Desactivar consulta
     */
    public function desactivar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('consultas');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('consultas');
        }

        $id = (int)getPost('id', 0);

        if ($id > 0) {
            $result = $this->consultaModel->desactivar($id);
            setFlash($result['success'] ? 'success' : 'error', $result['message']);
        }

        redirect('consultas');
    }
}
