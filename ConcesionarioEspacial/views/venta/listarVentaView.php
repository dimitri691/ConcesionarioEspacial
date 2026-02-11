<?php
require_once __DIR__ . '/../layout/header.php';
?>
<div class="admin-container">
    <div class="admin-header">
        <h1>Lista de Ventas</h1>
        <a href="index.php?controller=venta&action=insertar" class="admin-btn btn-green">Insertar Venta</a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Planeta destino</th>
                    <th>Sector</th>
                    <th>Hangar</th>
                    <th>Coste</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $venta): ?>
                    <tr>
                        <td><?= $venta['id'] ?></td>
                        <td>
                            <?= $venta['usuario_nombre'] ?>
                            <?= $venta['usuario_apellidos'] ?>
                        </td>
                        <td><?= $venta['usuario_email'] ?></td>
                        <td><?= $venta['planeta_destino'] ?></td>
                        <td><?= $venta['sector'] ?></td>
                        <td><?= $venta['hangar_entrega'] ?></td>
                        <td><?= $venta['coste_total'] ?> €</td>
                        <td><?= $venta['estado'] ?></td>
                        <td><?= $venta['fecha'] ?></td>
                        <td>
                            <a href="index.php?controller=venta&action=editar&id=<?= $venta['id'] ?>"
                                class="admin-btn btn-edit">Editar</a>
                            <a href="index.php?controller=venta&action=eliminar&id=<?= $venta['id'] ?>"
                                class="admin-btn btn-delete" onclick="return confirm('¿Estás seguro?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>