<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Editar Consulta</h1>
    </div>
</div>

<div class="row">
    <div class="col s12 m8">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Datos de la Consulta</span>

                <?php if ($flash): ?>
                    <div class="flash-message <?php echo $flash['type']; ?>">
                        <?php echo escape($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>?route=consultas&action=actualizar">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="id" value="<?php echo $consulta['id']; ?>">

                    <div class="row">
                        <div class="col s12">
                            <p><strong>Mascota:</strong> <?php echo escape($consulta['mascota_nombre'] ?? 'N/A'); ?></p>
                            <p><strong>Propietario:</strong> <?php echo escape(($consulta['propietario_nombre'] ?? '') . ' ' . ($consulta['propietario_apellido'] ?? '')); ?></p>
                            <p><strong>Veterinario:</strong> <?php echo escape(($consulta['veterinario_nombre'] ?? '') . ' ' . ($consulta['veterinario_apellido'] ?? '')); ?></p>
                            <p><strong>Fecha:</strong> <?php echo formatDate($consulta['fecha']); ?></p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input type="number" id="costo" name="costo" value="<?php echo $consulta['costo']; ?>" step="0.01" required>
                            <label for="costo" class="active">Costo *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12">
                            <input type="text" id="motivo" name="motivo" value="<?php echo escape($consulta['motivo']); ?>" required maxlength="255">
                            <label for="motivo" class="active">Motivo de la Consulta *</label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="input-field col s12">
                            <textarea id="diagnostico" name="diagnostico" class="materialize-textarea" maxlength="500"><?php echo escape($consulta['diagnostico'] ?? ''); ?></textarea>
                            <label for="diagnostico" class="active">Diagnóstico</label>
                        </div>
                    </div>

                    <div class="row action-buttons">
                        <div class="col s12">
                            <button type="submit" class="btn btn-primary">
                                <i class="material-icons left">save</i>
                                Guardar Cambios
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
