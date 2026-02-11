<?php
// Inicializar carrito
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Agregar al carrito
if (isset($_POST['agregar'])) {
    $id = $_POST['nave_id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $imagen = $_POST['imagen'];

    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad'] += 1;
    } else {
        $_SESSION['carrito'][$id] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'imagen' => $imagen,
            'cantidad' => 1
        ];
    }
}


// Eliminar del carrito
if (isset($_POST['eliminar'])) {
    $id = $_POST['id'];
    unset($_SESSION['carrito'][$id]);
}

// Vaciar carrito
if (isset($_POST['vaciar'])) {
    $_SESSION['carrito'] = [];
}

$total = 0;
?>
<?php
require_once __DIR__ . '/../views/layout/header.php';
?>
<div class="contenido">
    <div class="main">
        <h1 class="glow">Carrito de compras</h1>

        <?php if (empty($_SESSION['carrito'])): ?>
            <p class="carrito-empty">Tu carrito está vacío.</p>
        <?php else: ?>
            <table class="carrito-table">
                <thead>
                    <tr>
                        <th>Nave</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['carrito'] as $id => $item):
                        $subtotal = $item['precio'] * $item['cantidad'];
                        $total += $subtotal;
                        ?>
                        <tr>
                            <td class="carrito-nave">
                                <span><?= $item['nombre'] ?></span>
                            </td>
                            <td><?= number_format($item['precio'], 2) ?> €</td>
                            <td><?= $item['cantidad'] ?></td>
                            <td><?= number_format($subtotal, 2) ?> €</td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="id" value="<?= $id; ?>">
                                    <button type="submit" name="eliminar">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
            <form method="post">
                <button type="submit" name="vaciar" class="button-space">Vaciar carrito</button>
            </form>
        <?php endif; ?>
    </div>
<?php require_once __DIR__ . '/../views/layout/footer.php'; ?>