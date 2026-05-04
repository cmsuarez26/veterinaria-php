<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Consultas</h1>
    </div>
</div>

<div class="row">
    <div class="col s12">
        <a href="<?php echo BASE_URL; ?>?route=consultas&action=crear" class="btn btn-primary" style="margin-bottom: 20px;">
            <i class="material-icons left">add_circle</i>
            Nueva Consulta
        </a>
    </div>
</div>

<div class="row">
    <div class="col s12">
        <div class="table-container">
            <?php if (empty($consultas)): ?>
                <p class="center-align" style="padding: 40px; color: #999;">No hay consultas registradas</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Mascota</th>
                            <th>Propietario</th>
                            <th>Veterinario</th>
                            <th>Motivo</th>
                            <th>Costo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($consultas as $consulta): ?>
                            <tr>
                                <td><?php echo formatDate($consulta['fecha']); ?></td>
                                <td><?php echo escape($consulta['mascota_nombre'] ?? 'N/A'); ?></td>
                                <td><?php echo escape(($consulta['propietario_nombre'] ?? 'N/A') . ' ' . ($consulta['propietario_apellido'] ?? '')); ?></td>
                                <td><?php echo escape(($consulta['veterinario_nombre'] ?? 'N/A') . ' ' . ($consulta['veterinario_apellido'] ?? '')); ?></td>
                                <td><?php echo escape(substr($consulta['motivo'], 0, 30)); ?></td>
                                <td><?php echo formatMoney($consulta['costo']); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>?route=consultas&action=ver&id=<?php echo $consulta['id']; ?>" class="btn btn-small" style="background-color: #4caf50;">
                                        <i class="material-icons left">visibility</i>
                                        Ver
                                    </a>

                                    <a href="<?php echo BASE_URL; ?>?route=consultas&action=editar&id=<?php echo $consulta['id']; ?>" class="btn btn-small" style="background-color: #2196f3;">
                                        <i class="material-icons left">edit</i>
                                        Editar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$view = VIEWS_PATH . 'layout.php';
include $view;
?>
