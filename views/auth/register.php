<?php
$view = __FILE__;
ob_start();
?>

<div class="row">
    <div class="col s12">
        <h1 class="page-title">Registrar Nuevo Usuario</h1>
    </div>
</div>

<div class="row">
    <div class="col s12 m6">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Nuevo Usuario</span>

                <?php if ($flash): ?>
                    <div class="flash-message <?php echo $flash['type']; ?>">
                        <?php echo escape($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>?route=register&action=process">
                    <div class="form-group">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    </div>

                    <div class="form-group">
                        <div class="input-field">
                            <input type="email" id="email" name="email" required value="<?php echo escape(getPost('email')); ?>">
                            <label for="email">Email</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-field">
                            <input type="password" id="password" name="password" required minlength="6">
                            <label for="password">Contraseña (mínimo 6 caracteres)</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-field">
                            <input type="password" id="password_confirm" name="password_confirm" required minlength="6">
                            <label for="password_confirm">Confirmar Contraseña</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-field">
                            <select name="rol" id="rol">
                                <option value="veterinario">Veterinario</option>
                                <option value="admin">Admin</option>
                            </select>
                            <label for="rol">Rol</label>
                        </div>
                    </div>

                    <div class="form-group action-buttons">
                        <button type="submit" class="btn btn-primary">
                            <i class="material-icons left">person_add</i>
                            Registrar Usuario
                        </button>
                        <a href="<?php echo BASE_URL; ?>?route=dashboard" class="btn btn-secondary">
                            <i class="material-icons left">arrow_back</i>
                            Volver
                        </a>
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
