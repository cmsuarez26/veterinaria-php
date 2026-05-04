<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Propietarios</h1>
    </div>
</div>

<div class="row">
    <div class="col s12">
        <a href="<?php echo BASE_URL; ?>?route=propietarios&action=crear" class="btn btn-primary" style="margin-bottom: 20px;">
            <i class="material-icons left">person_add</i>
            Nuevo Propietario
        </a>
    </div>
</div>

<div class="row">
    <div class="col s12">
        <div class="table-container">
            <?php if (empty($propietarios)): ?>
                <p class="center-align" style="padding: 40px; color: #999;">No hay propietarios registrados</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($propietarios as $propietario): ?>
                            <tr>
                                <td><?php echo escape($propietario['nombre'] . ' ' . $propietario['apellido']); ?></td>
                                <td><?php echo escape($propietario['email']); ?></td>
                                <td><?php echo escape($propietario['telefono']); ?></td>
                                <td><?php echo escape($propietario['direccion'] ?? '-'); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>?route=propietarios&action=editar&id=<?php echo $propietario['id']; ?>" class="btn btn-small" style="background-color: #2196f3;">
                                        <i class="material-icons left">edit</i>
                                        Editar
                                    </a>

                                    <form method="POST" action="<?php echo BASE_URL; ?>?route=propietarios&action=desactivar" style="display: inline;">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="id" value="<?php echo $propietario['id']; ?>">
                                        <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('¿Desactivar propietario?');" style="background-color: #f44336;">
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
