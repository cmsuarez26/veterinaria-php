<?php
$flash = getFlash();
ob_start();
?>

<div style="
    min-height: calc(100vh - 64px);
    background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url('https://plus.unsplash.com/premium_photo-1661962620229-614e281fe009?q=80&w=869&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 16px;
    margin: -24px -16px;
">
    <div style="width: 100%; max-width: 440px;">
        <div class="card z-depth-3">
            <div class="card-content" style="padding: 36px;">

                <div class="center-align" style="margin-bottom: 28px;">
                    <i class="material-icons" style="font-size: 64px; color: #1976d2;">pets</i>
                    <h5 style="margin: 8px 0 4px; color: #333; font-weight: 500;"><?php echo APP_NAME; ?></h5>
                    <p style="color: #888; font-size: 14px;">Sistema de Gestión Veterinaria</p>
                </div>

                <?php if ($flash): ?>
                    <div class="card-panel <?php echo $flash['type'] === 'error' ? 'red lighten-4 red-text text-darken-2' : 'green lighten-4 green-text text-darken-2'; ?>"
                         style="border-radius: 4px; padding: 12px 16px; margin-bottom: 16px;">
                        <?php echo escape($flash['message']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>?route=login&action=process">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <div class="input-field">
                        <i class="material-icons prefix">email</i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            value="<?php echo escape(getPost('email')); ?>"
                        >
                        <label for="email">Correo electrónico</label>
                    </div>

                    <div class="input-field">
                        <i class="material-icons prefix">lock</i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                        >
                        <label for="password">Contraseña</label>
                    </div>

                    <div style="margin-top: 28px; text-align: center;">
                        <button type="submit" class="btn btn-primary waves-effect waves-light" style="min-width: 200px;">
                            <i class="material-icons left">login</i>
                            Iniciar Sesión
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <p class="center-align" style="color: rgba(255,255,255,0.7); font-size: 12px; margin-top: 12px;">
            &copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>
        </p>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEWS_PATH . 'layout.php';
?>