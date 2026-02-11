<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="admin-container">
    <div class="admin-form-card">
        <h2>Editar Usuario</h2>

        <form action="index.php?controller=usuario&action=editar" method="post" enctype="multipart/form-data"
            class="admin-form">
            <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>">

            <label for="apellidos">Apellidos</label>
            <input type="text" name="apellidos" id="apellidos" value="<?= htmlspecialchars($usuario['apellidos']) ?>">

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($usuario['email']) ?>">

            <label for="password">Password (dejar en blanco para no cambiar)</label>
            <input type="password" name="password" id="password" placeholder="Nueva contraseña">

            <label for="rol">Rol</label>
            <select name="rol" id="rol">
                <option value="usuario" <?= $usuario['rol'] == 'usuario' ? 'selected' : '' ?>>Usuario</option>
                <option value="admin" <?= $usuario['rol'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>

            <label for="imagen">Imagen Actual</label>
            <div style="text-align: center; margin-bottom: 10px;">
                <?php if (!empty($usuario['imagen'])): ?>
                    <img src="uploads/<?= htmlspecialchars($usuario['imagen']) ?>" alt="Avatar"
                        style="width: 100px; border-radius: 50%; border: 2px solid #c77dff;">
                <?php else: ?>
                    <p>Sin imagen</p>
                <?php endif; ?>
            </div>
            <input type="file" name="imagen" id="imagen">

            <input type="submit" value="Guardar Cambios" class="button-space" style="width:100%">
        </form>
    </div>
</div>


<?php require_once __DIR__ . '/../layout/footer.php'; ?>