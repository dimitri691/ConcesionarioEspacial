<?php
require_once __DIR__ . '/../layout/header.php';
?>
<div class="admin-container">
    <div class="admin-header">
        <h1>Lista de Naves</h1>
        <a href="index.php?controller=nave&action=insertar" class="admin-btn btn-green">Crear Nave</a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Categoria</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Precio</th>
                    <th>Oferta</th>
                    <th>Stock</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($naves as $nave): ?>
                    <tr>
                        <td><?= $nave['id'] ?></td>
                        <td><?= $nave['categoria_nombre'] ?></td>
                        <td><?= $nave['nombre'] ?></td>
                        <td><?= $nave['descripcion'] ?></td>
                        <td><?= $nave['precio'] ?> €</td>
                        <td><?= $nave['oferta'] ?></td>
                        <td><?= $nave['stock'] ?></td>
                        <td>
                            <?php if (!empty($nave['imagen'])): ?>
                                <img src="uploads/<?= htmlspecialchars($nave['imagen']) ?>"
                                    alt="<?= htmlspecialchars($nave['nombre']) ?>">
                            <?php else: ?>
                                <span style="color: #666;">Sin imagen</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="index.php?controller=nave&action=editar&id=<?= $nave['id'] ?>"
                                class="admin-btn btn-edit">Editar</a>
                            <a href="index.php?controller=nave&action=eliminar&id=<?= $nave['id'] ?>"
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