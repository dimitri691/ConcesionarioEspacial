<?php
require_once __DIR__ . '/../layout/header.php';
?>
<div class="admin-container">
    <div class="admin-header">
        <h1>Lista de Categorias</h1>
        <a href="index.php?controller=categoria&action=insertar" class="admin-btn btn-green">Crear Categoria</a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $categoria): ?>
                    <tr>
                        <td><?= $categoria['id'] ?></td>
                        <td><?= $categoria['nombre'] ?></td>
                        <td>
                            <a href="index.php?controller=categoria&action=editar&id=<?= $categoria['id'] ?>"
                                class="admin-btn btn-edit">Editar</a>
                            <a href="index.php?controller=categoria&action=eliminar&id=<?= $categoria['id'] ?>"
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