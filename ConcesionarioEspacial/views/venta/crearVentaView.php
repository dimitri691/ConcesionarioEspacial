<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="admin-container">
    <div class="admin-form-card">
        <h2>Crear Venta</h2>

        <form action="index.php?controller=venta&action=insertar" method="post" class="admin-form">
            <label for="coste_total">Coste Total</label>
            <input type="number" name="coste_total" id="coste_total">

            <label for="estado">Estado</label>
            <input type="text" name="estado" id="estado">

            <label for="fecha">Fecha</label>
            <input type="date" name="fecha" id="fecha">

            <label for="hangar_entrega">Hangar Entrega</label>
            <input type="text" name="hangar_entrega" id="hangar_entrega">

            <label for="planeta_destino">Planeta Destino</label>
            <input type="text" name="planeta_destino" id="planeta_destino">

            <label for="sector">Sector</label>
            <input type="text" name="sector" id="sector">

            <label for="usuario_id">Usuario (Email)</label>
            <select name="usuario_id" id="usuario_id" required>
                <option value="">Selecciona un usuario</option>
                <?php foreach ($usuarios as $usuario): ?>
                    <option value="<?= $usuario['id'] ?>">
                        <?= $usuario['email'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="submit" value="Guardar Venta" class="button-space" style="width:100%">
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>