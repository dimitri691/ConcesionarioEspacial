<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="admin-container">
    <div class="admin-form-card">
        <h2>Crear Usuario</h2>

        <form action="index.php?controller=usuario&action=insertar" method="post" enctype="multipart/form-data"
            class="admin-form">

            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" required>

            <label for="apellidos">Apellidos</label>
            <input type="text" name="apellidos" id="apellidos" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <label for="rol">Rol</label>
            <select name="rol" id="rol" required>
                <option value="usuario">Usuario</option>
                <option value="admin">Admin</option>
            </select>

            <label for="imagen">Imagen</label>
            <input type="file" name="imagen" id="imagen">

            <input type="submit" value="Crear Usuario" class="button-space" style="width:100%">
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>