<?php
error_log('ROUTE: ' . ($_GET['route'] ?? 'EMPTY') . ' ACTION: ' . ($_GET['action'] ?? 'EMPTY'));

// ==============================
// CARGA DE ARCHIVOS
// ==============================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../src/helpers.php';

// Modelos
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Propietario.php';
require_once __DIR__ . '/../models/Mascota.php';
require_once __DIR__ . '/../models/Consulta.php';

// Controladores
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/PropietarioController.php';
require_once __DIR__ . '/../controllers/MascotaController.php';
require_once __DIR__ . '/../controllers/ConsultaController.php';

// ==============================
// ROUTING
// ==============================

$route  = $_GET['route']  ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// ==============================
// ROUTER
// ==============================

try {
    switch ($route) {

        case 'login':
            $controller = new AuthController();
            ($action === 'process')
                ? $controller->login()
                : $controller->loginForm();
            break;

        case 'logout':
            (new AuthController())->logout();
            break;

        case 'register':
            $controller = new AuthController();
            ($action === 'process')
                ? $controller->register()
                : $controller->registerForm();
            break;

        case 'dashboard':
            if (!isAuthenticated()) {
                redirect('login');
            }
            $user = getAuthUser();
            require VIEWS_PATH . 'dashboard.php';
            break;

        case 'propietarios':
            $controller = new PropietarioController();
            match ($action) {
                'crear'         => $controller->crearForm(),
                'crear_process' => $controller->crear(),
                'editar'        => $controller->editarForm(),
                'actualizar'    => $controller->actualizar(),
                'desactivar'    => $controller->desactivar(),
                default         => $controller->listar(),
            };
            break;

        case 'mascotas':
            $controller = new MascotaController();
            match ($action) {
                'crear'         => $controller->crearForm(),
                'crear_process' => $controller->crear(),
                'editar'        => $controller->editarForm(),
                'actualizar'    => $controller->actualizar(),
                'desactivar'    => $controller->desactivar(),
                default         => $controller->listar(),
            };
            break;

        case 'consultas':
            $controller = new ConsultaController();
            match ($action) {
                'crear'         => $controller->crearForm(),
                'crear_process' => $controller->crear(),
                'editar'        => $controller->editarForm(),
                'actualizar'    => $controller->actualizar(),
                'ver'           => $controller->ver(),
                'desactivar'    => $controller->desactivar(),
                default         => $controller->listar(),
            };
            break;

        default:
            redirect(isAuthenticated() ? 'dashboard' : 'login');
    }

} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
}