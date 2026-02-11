<?php
session_start();
require_once '../autoload.php';

$naveModel = new Nave();
$naveId = isset($_GET['id']) ? $_GET['id'] : null;
$nave = null;

if ($naveId) {
    $nave = $naveModel->filtrarId($naveId);
}

if (!$nave) {
    echo "Nave no encontrada.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <div class="stars stars1"></div>
    <div class="stars stars2"></div>
    <div class="stars stars3"></div>

    <div class="nebula"></div>

    <div class="barra">
        <a href="index.php"><img src="images/logo.png" alt="Logo"></a>
        <a href="index.php">INICIO</a>
        <a href="gama.php">GAMA</a>
        <a href="carrito.php">CARRITO</a>
        <div class="buscador">
            <button type="submit"><img src="images/avatar.png" alt="Avatar"></button>
        </div>
    </div>
    <div class="contenido">
        <div class="nave-detalle">

            <div class="nave-detalle-img">
                <img src="../uploads/<?= $nave['imagen'] ?>" alt="<?= $nave['nombre'] ?>">
            </div>

            <div class="nave-detalle-info">
                <h1 class="glow"><?= $nave['nombre'] ?></h1>

                <p class="descripcion">
                    <?= $nave['descripcion'] ?>
                </p>

                <div class="precio">
                    <?= number_format($nave['precio'], 2) ?> €
                </div>

                <form method="post" action="carrito.php">
                    <input type="hidden" name="nave_id" value="<?= $nave['id'] ?>">
                    <input type="hidden" name="nombre" value="<?= $nave['nombre'] ?>">
                    <input type="hidden" name="precio" value="<?= $nave['precio'] ?>">
                    <input type="hidden" name="imagen" value="<?= $nave['imagen'] ?>">
                    <?php if (!isset($_SESSION['usuario_id'])): ?>
                        <a href="../index.php?controller=usuario&action=login&return_id=<?= $nave['id'] ?>"
                            class="button-space" style="display:inline-block; text-align:center;">
                            Añadir al carrito
                        </a>
                    <?php else: ?>
                        <button class="button-space" name="agregar">Añadir al carrito</button>
                    <?php endif; ?>
                </form>



            </div>

        </div>
    </div>
</body>

</html>