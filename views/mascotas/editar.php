<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Editar Mascota</h1>
    </div>
</div>

<div class="row">
    <div class="col s12 m8">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Datos de la Mascota</span>

                <?php if ($flash): ?>
                    <div class="flash-message <?php echo $flash['type']; ?>">
                        <?php echo escape($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>?route=mascotas&action=actualizar">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="id" value="<?php echo $mascota['id']; ?>">

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="text" id="nombre" name="nombre" value="<?php echo escape($mascota['nombre']); ?>" required maxlength="100">
                            <label for="nombre" class="active">Nombre *</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="text" id="especie" name="especie" value="<?php echo escape($mascota['especie']); ?>" required maxlength="50">
                            <label for="especie" class="active">Especie *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="text" id="raza" name="raza" value="<?php echo escape($mascota['raza'] ?? ''); ?>" maxlength="100">
                            <label for="raza" class="active">Raza</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo escape($mascota['fecha_nacimiento'] ?? ''); ?>">
                            <label for="fecha_nacimiento" class="active">Fecha de Nacimiento</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col s12">
                            <p style="color: #666;">Propietario: <strong><?php echo escape($mascota['propietario_nombre'] . ' ' . $mascota['propietario_apellido']); ?></strong></p>
                        </div>
                    </div>

                    <div class="row action-buttons">
                        <div class="col s12">
                            <button type="submit" class="btn btn-primary">
                                <i class="material-icons left">save</i>
                                Guardar Cambios
                            </button>
                            <a href="<?php echo BASE_URL; ?>?route=mascotas" class="btn btn-secondary">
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
