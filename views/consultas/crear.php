<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Registrar Consulta</h1>
    </div>
</div>

<div class="row">
    <div class="col s12 m8">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Formulario de Consulta</span>

                <?php if ($flash): ?>
                    <div class="flash-message <?php echo $flash['type']; ?>">
                        <?php echo escape($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>?route=consultas&action=crear_process">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="datetime-local" id="fecha" name="fecha" required>
                            <label for="fecha">Fecha y Hora *</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <input type="number" id="costo" name="costo" step="0.01" required>
                            <label for="costo">Costo *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <select name="id_mascota" id="id_mascota" required>
                                <option value="">Seleccionar Mascota *</option>
                                <?php foreach ($mascotas as $mascota): ?>
                                    <option value="<?php echo $mascota['id']; ?>">
                                        <?php echo escape($mascota['nombre']); ?> (<?php echo escape($mascota['propietario_nombre']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="id_mascota">Mascota *</label>
                        </div>

                        <div class="input-field col s12 m6">
                            <select name="id_veterinario" id="id_veterinario" required>
                                <option value="">Seleccionar Veterinario *</option>
                                <?php foreach ($veterinarios as $vet): ?>
                                    <option value="<?php echo $vet['id']; ?>">
                                        <?php echo escape($vet['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="id_veterinario">Veterinario *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12">
                            <input type="text" id="motivo" name="motivo" required maxlength="255">
                            <label for="motivo">Motivo de la Consulta *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12">
                            <textarea id="diagnostico" name="diagnostico" class="materialize-textarea" maxlength="500"></textarea>
                            <label for="diagnostico">Diagnóstico</label>
                        </div>
                    </div>

                    <div class="row action-buttons">
                        <div class="col s12">
                            <button type="submit" class="btn btn-primary">
                                <i class="material-icons left">save</i>
                                Registrar Consulta
                            </button>
                            <a href="<?php echo BASE_URL; ?>?route=consultas" class="btn btn-secondary">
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
