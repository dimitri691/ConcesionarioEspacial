<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="login-container">
    <div class="login-card">
        <h1>Iniciar Sesión</h1>

        <?php if (!empty($error) || isset($_SESSION['error'])): ?>
            <div class="error-message">
                <?= !empty($error) ? $error : $_SESSION['error'] ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/ConcesionarioEspacial/index.php?controller=usuario&action=login">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="tu@email.com">
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" required placeholder="********">
            </div>
            <button type="submit" class="btn-login">Ingresar</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>