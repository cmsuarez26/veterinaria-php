<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h4 class="page-title">Bienvenida 👋</h4>
        <p class="grey-text text-darken-1">
            Hola <?php echo escape($user['email']); ?>, aquí tienes un resumen del sistema.
        </p>
    </div>
</div>

<div class="row">

    <!-- Propietarios -->
    <div class="col s12 m6 l3">
        <div class="card hoverable">
            <div class="card-content center-align">
                <i class="material-icons large green-text">people</i>
                <h6>Propietarios</h6>
                <p class="grey-text">Gestión de clientes</p>
            </div>
            <div class="card-action center-align">
                <a href="<?php echo BASE_URL; ?>?route=propietarios" class="btn green">
                    Ver
                </a>
            </div>
        </div>
    </div>

    <!-- Mascotas -->
    <div class="col s12 m6 l3">
        <div class="card hoverable">
            <div class="card-content center-align">
                <i class="material-icons large blue-text">pets</i>
                <h6>Mascotas</h6>
                <p class="grey-text">Registro de animales</p>
            </div>
            <div class="card-action center-align">
                <a href="<?php echo BASE_URL; ?>?route=mascotas" class="btn blue">
                    Ver
                </a>
            </div>
        </div>
    </div>

    <!-- Consultas -->
    <div class="col s12 m6 l3">
        <div class="card hoverable">
            <div class="card-content center-align">
                <i class="material-icons large orange-text">medical_services</i>
                <h6>Consultas</h6>
                <p class="grey-text">Historial clínico</p>
            </div>
            <div class="card-action center-align">
                <a href="<?php echo BASE_URL; ?>?route=consultas" class="btn orange">
                    Ver
                </a>
            </div>
        </div>
    </div>

    <!-- Sistema -->
    <div class="col s12 m6 l3">
        <div class="card hoverable">
            <div class="card-content center-align">
                <i class="material-icons large purple-text">settings</i>
                <h6>Sistema</h6>
                <p class="grey-text">Rol actual</p>
                <span class="new badge purple" data-badge-caption="">
                    <?php echo ucfirst($user['rol']); ?>
                </span>
            </div>
        </div>
    </div>

</div>

<!-- Acciones rápidas -->
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Acciones rápidas</span>
                <div class="section">
                    <a href="<?php echo BASE_URL; ?>?route=propietarios&action=crear" class="btn green">
                        Nuevo Propietario
                    </a>
                    <a href="<?php echo BASE_URL; ?>?route=mascotas&action=crear" class="btn blue">
                        Nueva Mascota
                    </a>
                    <a href="<?php echo BASE_URL; ?>?route=consultas&action=crear" class="btn orange">
                        Nueva Consulta
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$view = VIEWS_PATH . 'layout.php';
include $view;
?>