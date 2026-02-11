<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="admin-container">
    <div class="admin-form-card">
        <h2>Crear Nave</h2>

        <form action="index.php?controller=nave&action=insertar" method="post" enctype="multipart/form-data"
            class="admin-form">
            <label for="categoria_id">Categoria</label>
            <select name="categoria_id" id="categoria_id">
                <option value="">Seleccionar Categoria</option>
                <?php foreach ($categorias as $categoria) { ?>
                    <option value="<?php echo $categoria['id']; ?>">
                        <?php echo $categoria['nombre']; ?>
                    </option>
                <?php } ?>
            </select>

            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre">

            <label for="descripcion">Descripcion</label>
            <input type="text" name="descripcion" id="descripcion">

            <label for="precio">Precio</label>
            <input type="number" name="precio" id="precio">

            <label for="oferta">Oferta</label>
            <input type="number" name="oferta" id="oferta">

            <label for="stock">Stock</label>
            <input type="number" name="stock" id="stock">

            <label for="fecha_fabricacion">Fecha Fabricacion</label>
            <input type="date" name="fecha_fabricacion" id="fecha_fabricacion">

            <label for="imagen">Imagen</label>
            <input type="file" name="imagen" id="imagen">

            <input type="submit" value="Crear Nave" class="button-space" style="width:100%">
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>