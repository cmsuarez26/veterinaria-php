<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Detalle de Consulta</h1>
    </div>
</div>

<div class="row">
    <div class="col s12 m8">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Información de la Consulta</span>

                <div style="margin-bottom: 20px; line-height: 1.8;">
                    <p><strong>ID:</strong> <?php echo $consulta['id']; ?></p>
                    <p><strong>Fecha:</strong> <?php echo formatDate($consulta['fecha']); ?></p>
                    <p><strong>Mascota:</strong> <?php echo escape($consulta['mascota_nombre'] ?? 'N/A'); ?></p>
                    <p><strong>Propietario:</strong> <?php echo escape(($consulta['propietario_nombre'] ?? '') . ' ' . ($consulta['propietario_apellido'] ?? '')); ?></p>
                    <p><strong>Veterinario:</strong> <?php echo escape(($consulta['veterinario_nombre'] ?? '') . ' ' . ($consulta['veterinario_apellido'] ?? '')); ?></p>
                    <p><strong>Motivo:</strong> <?php echo escape($consulta['motivo']); ?></p>
                    <p><strong>Diagnóstico:</strong></p>
                    <div style="background-color: #f5f5f5; padding: 10px; border-radius: 4px; margin-top: 5px;">
                        <?php echo nl2br(escape($consulta['diagnostico'] ?? 'Sin diagnóstico registrado')); ?>
                    </div>
                    <p style="margin-top: 15px;"><strong>Costo:</strong> <span style="font-size: 18px; color: #4caf50; font-weight: 600;"><?php echo formatMoney($consulta['costo']); ?></span></p>
                </div>

                <hr>

                <div class="action-buttons">
                    <a href="<?php echo BASE_URL; ?>?route=consultas&action=editar&id=<?php echo $consulta['id']; ?>" class="btn btn-primary">
                        <i class="material-icons left">edit</i>
                        Editar
                    </a>
                    <a href="<?php echo BASE_URL; ?>?route=consultas" class="btn btn-secondary">
                        <i class="material-icons left">arrow_back</i>
                        Volver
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
