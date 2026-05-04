<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Editar Propietario</h1>
    </div>
</div>

<div class="row">
    <div class="col s12 m8">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Datos del Propietario</span>

                <?php if ($flash): ?>
                    <div class="flash-message <?php echo $flash['type']; ?>">
                        <?php echo escape($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>?route=propietarios&action=actualizar">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="id" value="<?php echo $propietario['id']; ?>">

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="text" id="nombre" name="nombre" value="<?php echo escape($propietario['nombre']); ?>" required maxlength="100">
                            <label for="nombre" class="active">Nombre *</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="text" id="apellido" name="apellido" value="<?php echo escape($propietario['apellido']); ?>" required maxlength="100">
                            <label for="apellido" class="active">Apellido *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="email" id="email" name="email" value="<?php echo escape($propietario['email']); ?>" required maxlength="150">
                            <label for="email" class="active">Email *</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="tel" id="telefono" name="telefono" value="<?php echo escape($propietario['telefono']); ?>" required maxlength="15">
                            <label for="telefono" class="active">Teléfono *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12">
                            <input type="text" id="direccion" name="direccion" value="<?php echo escape($propietario['direccion'] ?? ''); ?>" maxlength="255">
                            <label for="direccion" class="active">Dirección</label>
                        </div>
                    </div>

                    <div class="row action-buttons">
                        <div class="col s12">
                            <button type="submit" class="btn btn-primary">
                                <i class="material-icons left">save</i>
                                Guardar Cambios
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
