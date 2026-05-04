<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
     <!-- Compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f5f5f5;
            font-family: 'Roboto', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── Nav ── */
        nav {
            background-color: #1976d2;
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        }

        nav .brand-logo {
            margin-left: 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        nav ul li a {
            padding: 0 15px;
            transition: background-color 0.2s ease;
        }

        nav ul li a:hover {
            background-color: rgba(255,255,255,0.12);
        }

        /* Sidenav */
        .sidenav li a {
            color: #333;
        }

        /* ── Main ── */
        main {
            flex: 1;
            padding: 24px 16px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ── Flash ── */
        .flash-message {
            margin-bottom: 20px;
            border-radius: 4px;
            padding: 14px 18px;
            animation: slideDown 0.3s ease;
        }

        .flash-message.success { background-color: #4caf50; color: white; }
        .flash-message.error   { background-color: #f44336; color: white; }

        @keyframes slideDown {
            from { transform: translateY(-16px); opacity: 0; }
            to   { transform: translateY(0);     opacity: 1; }
        }

        /* ── Cards ── */
        .card {
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.08);
        }

        .card-title {
            font-weight: 600;
            color: #1976d2;
            font-size: 18px;
        }

        /* ── Botones ── */
        .btn {
            border-radius: 2px;
            text-transform: uppercase;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .btn-primary   { background-color: #1976d2; }
        .btn-primary:hover  { background-color: #1565c0; }
        .btn-danger    { background-color: #f44336; }
        .btn-danger:hover   { background-color: #d32f2f; }
        .btn-secondary { background-color: #757575; }
        .btn-secondary:hover { background-color: #616161; }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px;
        }

        .action-buttons .btn { margin: 0; }

        /* ── Formularios ── */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="date"],
        input[type="datetime-local"],
        input[type="number"],
        textarea,
        select {
            border-bottom: 1px solid #b3e5fc !important;
            border-radius: 0;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="date"]:focus,
        input[type="datetime-local"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        select:focus {
            border-bottom: 2px solid #1976d2 !important;
            box-shadow: 0 1px 0 0 #1976d2 !important;
        }

        label { color: #666; }
        label.active { color: #1976d2 !important; }

        /* ── Tablas ── */
        .table-container {
            background: white;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        table { margin: 0; width: 100%; }

        th {
            background-color: #1976d2;
            color: white;
            font-weight: 600;
            padding: 14px 12px;
        }

        td {
            border-bottom: 1px solid #e0e0e0;
            padding: 12px;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #f5f9ff; }

        /* ── Títulos ── */
        .page-title {
            font-size: 28px;
            font-weight: 300;
            color: #333;
            margin-bottom: 20px;
        }

        /* ── Footer ── */
        footer {
            background-color: #263238;
            color: rgba(255,255,255,0.8);
            padding: 18px;
            text-align: center;
            margin-top: auto;
            border-top: 3px solid #1976d2;
            font-size: 13px;
        }

        /* ── Responsive tablas ── */
        @media (max-width: 600px) {
            .table-container { overflow-x: auto; }
            .page-title { font-size: 22px; }
            .action-buttons { flex-direction: column; }
            .action-buttons .btn { width: 100%; text-align: center; }
        }
    </style>
</head>

<body>
    <nav>
        <div class="nav-wrapper">
            <a href="<?php echo BASE_URL; ?>?route=dashboard" class="brand-logo">
                <i class="material-icons">pets</i>
                <?php echo APP_NAME; ?>
            </a>

            <a href="#" data-target="mobile-menu" class="sidenav-trigger">
                <i class="material-icons">menu</i>
            </a>

            <?php if (isAuthenticated()): ?>
                <ul class="right hide-on-med-and-down">
                    <li><a href="<?php echo BASE_URL; ?>?route=dashboard">Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?route=propietarios">Propietarios</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?route=mascotas">Mascotas</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?route=consultas">Consultas</a></li>
                    <?php if (getAuthUser()['rol'] === 'admin'): ?>
                        <li><a href="<?php echo BASE_URL; ?>?route=register">Registrar Usuario</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo BASE_URL; ?>?route=logout">Cerrar Sesión</a></li>
                </ul>

                <ul class="sidenav" id="mobile-menu">
                    <li class="sidenav-header" style="padding:16px;background:#1976d2;color:white;">
                        <span style="font-weight:600;"><?php echo APP_NAME; ?></span>
                    </li>
                    <li><a href="<?php echo BASE_URL; ?>?route=dashboard"><i class="material-icons">dashboard</i>Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?route=propietarios"><i class="material-icons">people</i>Propietarios</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?route=mascotas"><i class="material-icons">pets</i>Mascotas</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?route=consultas"><i class="material-icons">medical_services</i>Consultas</a></li>
                    <?php if (getAuthUser()['rol'] === 'admin'): ?>
                        <li><a href="<?php echo BASE_URL; ?>?route=register"><i class="material-icons">person_add</i>Registrar Usuario</a></li>
                    <?php endif; ?>
                    <li class="divider"></li>
                    <li><a href="<?php echo BASE_URL; ?>?route=logout"><i class="material-icons">logout</i>Cerrar Sesión</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </nav>

    <main>
        <div class="container">
            <?php if (isset($flash) && $flash): ?>
                <div class="flash-message <?php echo $flash['type']; ?>">
                    <?php echo escape($flash['message']); ?>
                </div>
            <?php endif; ?>

            <?php echo $content; ?>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Todos los derechos reservados.</p>
    </footer>
     <!-- Compiled and minified JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.AutoInit();
        });
    </script>
</body>

</html>