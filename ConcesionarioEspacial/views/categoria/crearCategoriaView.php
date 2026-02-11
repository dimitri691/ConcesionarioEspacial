<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="admin-container">
    <div class="admin-form-card">
        <h2>Crear Categoria</h2>

        <form action="index.php?controller=categoria&action=insertar" method="post" class="admin-form">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre">
            <input type="submit" value="Crear Categoria" class="button-space" style="width:100%">
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>