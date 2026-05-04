<?php

/**
 * Controlador de Mascotas
 */

class MascotaController
{
    private Mascota $mascotaModel;
    private Propietario $propietarioModel;

    public function __construct()
    {
        $this->mascotaModel = new Mascota();
        $this->propietarioModel = new Propietario();

        if (!isAuthenticated()) {
            redirect('login');
        }
    }

    /**
     * Listar mascotas
     */
    public function listar(): void
    {
        $mascotas = $this->mascotaModel->obtenerTodas();
        $flash = getFlash();
        require VIEWS_PATH . 'mascotas/listar.php';
    }

    /**
     * Mostrar formulario de creación
     */
    public function crearForm(): void
    {
        $propietarios = $this->propietarioModel->obtenerTodos();
        $flash = getFlash();
        require VIEWS_PATH . 'mascotas/crear.php';
    }

    /**
     * Procesar creación
     */
    public function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('mascotas/crear');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('mascotas/crear');
        }

        $datos = [
            'nombre' => getPost('nombre'),
            'especie' => getPost('especie'),
            'raza' => getPost('raza'),
            'fecha_nacimiento' => getPost('fecha_nacimiento'),
            'id_propietario' => getPost('id_propietario')
        ];

        $result = $this->mascotaModel->crear($datos);

        if ($result['success']) {
            setFlash('success', $result['message']);
            redirect('mascotas');
        } else {
            setFlash('error', $result['message']);
            redirect('mascotas/crear');
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editarForm(): void
    {
        $id = (int)getGet('id', 0);

        if ($id <= 0) {
            redirect('mascotas');
        }

        $mascota = $this->mascotaModel->obtenerPorId($id);

        if (!$mascota) {
            setFlash('error', 'Mascota no encontrada');
            redirect('mascotas');
        }

        $propietarios = $this->propietarioModel->obtenerTodos();
        $flash = getFlash();
        require VIEWS_PATH . 'mascotas/editar.php';
    }

    /**
     * Procesar edición
     */
    public function actualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('mascotas');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('mascotas');
        }

        $id = (int)getPost('id', 0);

        if ($id <= 0) {
            redirect('mascotas');
        }

        $datos = [
            'nombre' => getPost('nombre'),
            'especie' => getPost('especie'),
            'raza' => getPost('raza'),
            'fecha_nacimiento' => getPost('fecha_nacimiento')
        ];

        $result = $this->mascotaModel->actualizar($id, $datos);

        if ($result['success']) {
            setFlash('success', $result['message']);
            redirect('mascotas');
        } else {
            setFlash('error', $result['message']);
            redirect('mascotas/editar?id=' . $id);
        }
    }

    /**
     * Desactivar mascota
     */
    public function desactivar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('mascotas');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('mascotas');
        }

        $id = (int)getPost('id', 0);

        if ($id > 0) {
            $result = $this->mascotaModel->desactivar($id);
            setFlash($result['success'] ? 'success' : 'error', $result['message']);
        }

        redirect('mascotas');
    }
}
