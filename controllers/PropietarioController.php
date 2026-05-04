<?php

/**
 * Controlador de Propietarios
 */

class PropietarioController
{
    private Propietario $propietarioModel;

    public function __construct()
    {
        $this->propietarioModel = new Propietario();

        if (!isAuthenticated()) {
            redirect('login');
        }
    }

    /**
     * Listar propietarios
     */
    public function listar(): void
    {
        $propietarios = $this->propietarioModel->obtenerTodos();
        $flash = getFlash();
        require VIEWS_PATH . 'propietarios/listar.php';
    }

    /**
     * Mostrar formulario de creación
     */
    public function crearForm(): void
    {
        $flash = getFlash();
        require VIEWS_PATH . 'propietarios/crear.php';
    }

    /**
     * Procesar creación
     */
    public function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('propietarios/crear');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('propietarios/crear');
        }

        $datos = [
            'nombre' => getPost('nombre'),
            'apellido' => getPost('apellido'),
            'telefono' => getPost('telefono'),
            'email' => getPost('email'),
            'direccion' => getPost('direccion')
        ];

        $result = $this->propietarioModel->crear($datos);

        if ($result['success']) {
            setFlash('success', $result['message']);
            redirect('propietarios');
        } else {
            setFlash('error', $result['message']);
            redirect('propietarios/crear');
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editarForm(): void
    {
        $id = (int)getGet('id', 0);

        if ($id <= 0) {
            redirect('propietarios');
        }

        $propietario = $this->propietarioModel->obtenerPorId($id);

        if (!$propietario) {
            setFlash('error', 'Propietario no encontrado');
            redirect('propietarios');
        }

        $flash = getFlash();
        require VIEWS_PATH . 'propietarios/editar.php';
    }

    /**
     * Procesar edición
     */
    public function actualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('propietarios');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('propietarios');
        }

        $id = (int)getPost('id', 0);

        if ($id <= 0) {
            redirect('propietarios');
        }

        $datos = [
            'nombre' => getPost('nombre'),
            'apellido' => getPost('apellido'),
            'telefono' => getPost('telefono'),
            'email' => getPost('email'),
            'direccion' => getPost('direccion')
        ];

        $result = $this->propietarioModel->actualizar($id, $datos);

        if ($result['success']) {
            setFlash('success', $result['message']);
            redirect('propietarios');
        } else {
            setFlash('error', $result['message']);
            redirect('propietarios/editar?id=' . $id);
        }
    }

    /**
     * Desactivar propietario
     */
    public function desactivar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('propietarios');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('propietarios');
        }

        $id = (int)getPost('id', 0);

        if ($id > 0) {
            $result = $this->propietarioModel->desactivar($id);
            setFlash($result['success'] ? 'success' : 'error', $result['message']);
        }

        redirect('propietarios');
    }
}
