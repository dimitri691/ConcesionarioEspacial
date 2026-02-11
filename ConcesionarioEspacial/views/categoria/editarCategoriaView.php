<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="admin-container">
    <div class="admin-form-card">
        <h2>Editar Categoria</h2>

        <form action="index.php?controller=categoria&action=editar" method="post" class="admin-form">
            <input type="hidden" name="id" value="<?= $categoria['id'] ?>">

            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" value="<?= $categoria['nombre'] ?>">

            <input type="submit" value="Guardar Cambios" class="button-space" style="width:100%">
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php';