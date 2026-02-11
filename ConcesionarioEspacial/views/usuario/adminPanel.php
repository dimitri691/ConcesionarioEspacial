<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="admin-panel-container" style="padding-top: 100px; text-align: center; min-height: 80vh;">
    <h1 class="glow">Panel de Administración</h1>
    <div class="admin-grid"
        style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; max-width: 800px; margin: 50px auto;">

        <div class="admin-card"
            style="background: rgba(36, 0, 70, 0.85); padding: 30px; border-radius: 15px; border: 1px solid #c77dff;">
            <h2 style="color: #c77dff;">Naves</h2>
            <p>Gestionar flota de naves</p>
            <a href="/ConcesionarioEspacial/index.php?controller=nave&action=index" class="button-space">Gestionar</a>
        </div>

        <div class="admin-card"
            style="background: rgba(36, 0, 70, 0.85); padding: 30px; border-radius: 15px; border: 1px solid #c77dff;">
            <h2 style="color: #c77dff;">Usuarios</h2>
            <p>Gestionar usuarios y roles</p>
            <a href="/ConcesionarioEspacial/index.php?controller=usuario&action=index"
                class="button-space">Gestionar</a>
        </div>

        <div class="admin-card"
            style="background: rgba(36, 0, 70, 0.85); padding: 30px; border-radius: 15px; border: 1px solid #c77dff;">
            <h2 style="color: #c77dff;">Ventas</h2>
            <p>Ver historial de ventas</p>
            <a href="/ConcesionarioEspacial/index.php?controller=venta&action=index" class="button-space">Gestionar</a>
        </div>

        <div class="admin-card"
            style="background: rgba(36, 0, 70, 0.85); padding: 30px; border-radius: 15px; border: 1px solid #c77dff;">
            <h2 style="color: #c77dff;">Categorías</h2>
            <p>Administrar categorías</p>
            <a href="/ConcesionarioEspacial/index.php?controller=categoria&action=index"
                class="button-space">Gestionar</a>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>