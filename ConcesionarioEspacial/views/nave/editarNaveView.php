<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="admin-container">
    <div class="admin-form-card">
        <h2>Editar Nave</h2>

        <form action="index.php?controller=nave&action=editar" method="post" enctype="multipart/form-data"
            class="admin-form">
            <input type="hidden" name="id" value="<?= $nave['id'] ?>">

            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($nave['nombre']) ?>">

            <label for="categoria_id">Categoria</label>
            <select name="categoria_id" id="categoria_id">
                <option value="">Seleccionar Categoria</option>
                <?php foreach ($categorias as $categoria) { ?>
                    <option value="<?php echo $categoria['id']; ?>" <?= ($categoria['id'] == $nave['categoria_id']) ? 'selected' : '' ?>>
                        <?php echo $categoria['nombre']; ?>
                    </option>
                <?php } ?>
            </select>

            <label for="descripcion">Descripcion</label>
            <input type="text" name="descripcion" id="descripcion"
                value="<?= htmlspecialchars($nave['descripcion']) ?>">

            <label for="precio">Precio</label>
            <input type="number" name="precio" id="precio" value="<?= $nave['precio'] ?>">

            <label for="oferta">Oferta</label>
            <input type="number" name="oferta" id="oferta" value="<?= $nave['oferta'] ?>">

            <label for="stock">Stock</label>
            <input type="number" name="stock" id="stock" value="<?= $nave['stock'] ?>">

            <label for="fecha_fabricacion">Fecha Fabricacion</label>
            <input type="date" name="fecha_fabricacion" id="fecha_fabricacion"
                value="<?= $nave['fecha_fabricacion'] ?>">

            <label for="imagen">Imagen Actual</label>
            <div style="text-align: center; margin-bottom: 10px;">
                <?php if (!empty($nave['imagen'])): ?>
                    <img src="uploads/<?= htmlspecialchars($nave['imagen']) ?>"
                        alt="<?= htmlspecialchars($nave['nombre']) ?>"
                        style="width: 100px; border-radius: 10px; border: 2px solid #c77dff;">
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