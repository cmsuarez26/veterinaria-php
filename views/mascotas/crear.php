<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Registrar Mascota</h1>
    </div>
</div>

<div class="row">
    <div class="col s12 m8">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Formulario de Mascota</span>

                <?php if ($flash): ?>
                    <div class="flash-message <?php echo $flash['type']; ?>">
                        <?php echo escape($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>?route=mascotas&action=crear_process">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="text" id="nombre" name="nombre" required maxlength="100">
                            <label for="nombre">Nombre *</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="text" id="especie" name="especie" required maxlength="50">
                            <label for="especie">Especie *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="text" id="raza" name="raza" maxlength="100">
                            <label for="raza">Raza</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento">
                            <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12">
                            <select name="id_propietario" id="id_propietario" required>
                                <option value="">Seleccionar Propietario *</option>
                                <?php foreach ($propietarios as $propietario): ?>
                                    <option value="<?php echo $propietario['id']; ?>">
                                        <?php echo escape($propietario['nombre'] . ' ' . $propietario['apellido']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="id_propietario">Propietario *</label>
                        </div>
                    </div>

                    <div class="row action-buttons">
                        <div class="col s12">
                            <button type="submit" class="btn btn-primary">
                                <i class="material-icons left">save</i>
                                Registrar Mascota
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
