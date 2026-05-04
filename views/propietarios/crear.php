<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Registrar Propietario</h1>
    </div>
</div>

<div class="row">
    <div class="col s12 m8">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Formulario de Propietario</span>

                <?php if ($flash): ?>
                    <div class="flash-message <?php echo $flash['type']; ?>">
                        <?php echo escape($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>?route=propietarios&action=crear_process">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="text" id="nombre" name="nombre" required maxlength="100">
                            <label for="nombre">Nombre *</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="text" id="apellido" name="apellido" required maxlength="100">
                            <label for="apellido">Apellido *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="email" id="email" name="email" required maxlength="150">
                            <label for="email">Email *</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="tel" id="telefono" name="telefono" required maxlength="15">
                            <label for="telefono">Teléfono *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12">
                            <input type="text" id="direccion" name="direccion" maxlength="255">
                            <label for="direccion">Dirección</label>
                        </div>
                    </div>

                    <div class="row action-buttons">
                        <div class="col s12">
                            <button type="submit" class="btn btn-primary">
                                <i class="material-icons left">save</i>
                                Registrar Propietario
                            </button>
                            <a href="<?php echo BASE_URL; ?>?route=propietarios" class="btn btn-secondary">
                                <i class="material-icons left">arrow_back</i>
                                Volver
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$view = VIEWS_PATH . 'layout.php';
include $view;
?>
