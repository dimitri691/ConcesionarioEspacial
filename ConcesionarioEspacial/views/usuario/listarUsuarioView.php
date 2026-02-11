<?php
require_once __DIR__ . '/../layout/header.php';
?>
<div class="admin-container">
    <div class="admin-header">
        <h1>Lista de Usuarios</h1>
        <a href="index.php?controller=usuario&action=insertar" class="admin-btn btn-green">Crear Usuario</a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= $usuario['id'] ?></td>
                        <td><?= $usuario['nombre'] ?></td>
                        <td><?= $usuario['apellidos'] ?></td>
                        <td><?= $usuario['email'] ?></td>
                        <td><?= $usuario['rol'] ?></td>
                        <td>
                            <?php if (!empty($usuario['imagen'])): ?>
                                <img src="uploads/<?= htmlspecialchars($usuario['imagen']) ?>" alt="Avatar">
                            <?php else: ?>
                                <span style="color: #666;">Sin imagen</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="index.php?controller=usuario&action=editar&id=<?= $usuario['id'] ?>"
                                class="admin-btn btn-edit">Editar</a>
                            <a href="index.php?controller=usuario&action=eliminar&id=<?= $usuario['id'] ?>"
                                class="admin-btn btn-delete" onclick="return confirm('¿Estás seguro?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?php
require_once __DIR__ . '/../layout/footer.php';
?>