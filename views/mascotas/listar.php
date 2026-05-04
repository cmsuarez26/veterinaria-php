<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Mascotas</h1>
    </div>
</div>

<div class="row">
    <div class="col s12">
        <a href="<?php echo BASE_URL; ?>?route=mascotas&action=crear" class="btn btn-primary" style="margin-bottom: 20px;">
            <i class="material-icons left">add_pet</i>
            Nueva Mascota
        </a>
    </div>
</div>

<div class="row">
    <div class="col s12">
        <div class="table-container">
            <?php if (empty($mascotas)): ?>
                <p class="center-align" style="padding: 40px; color: #999;">No hay mascotas registradas</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Especie</th>
                            <th>Raza</th>
                            <th>Propietario</th>
                            <th>Nacimiento</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mascotas as $mascota): ?>
                            <tr>
                                <td><?php echo escape($mascota['nombre']); ?></td>
                                <td><?php echo escape($mascota['especie']); ?></td>
                                <td><?php echo escape($mascota['raza'] ?? '-'); ?></td>
                                <td><?php echo escape(($mascota['propietario_nombre'] ?? 'N/A') . ' ' . ($mascota['propietario_apellido'] ?? '')); ?></td>
                                <td><?php echo formatDateShort($mascota['fecha_nacimiento'] ?? ''); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>?route=mascotas&action=editar&id=<?php echo $mascota['id']; ?>" class="btn btn-small" style="background-color: #2196f3;">
                                        <i class="material-icons left">edit</i>
                                        Editar
                                    </a>

                                    <form method="POST" action="<?php echo BASE_URL; ?>?route=mascotas&action=desactivar" style="display: inline;">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="id" value="<?php echo $mascota['id']; ?>">
                                        <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('¿Desactivar mascota?');" style="background-color: #f44336;">
                                            <i class="material-icons left">delete</i>
                                            Desactivar
                                        </button>
                                    </form>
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
