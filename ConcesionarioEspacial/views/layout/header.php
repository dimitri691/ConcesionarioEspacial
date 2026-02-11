<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Concesionario Espacial</title>


    <link rel="stylesheet" href="/ConcesionarioEspacial/public/estilos.css">
</head>

<body>
    <div class="stars stars1"></div>
    <div class="stars stars2"></div>
    <div class="stars stars3"></div>
    <div class="nebula"></div>

    <div class="barra">
        <a href="/ConcesionarioEspacial/public/index.php"><img src="/ConcesionarioEspacial/public/images/logo.png"
                alt="Logo"></a>
        <a href="/ConcesionarioEspacial/public/index.php">INICIO</a>
        <a href="/ConcesionarioEspacial/public/gama.php">GAMA</a>
        <a href="/ConcesionarioEspacial/public/carrito.php">CARRITO</a>
        <div class="buscador">
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <span style="font-size: 0.8rem; margin-right: 10px; color: #c77dff;"><?= $_SESSION['usuario_rol'] ?></span>
                <a href="/ConcesionarioEspacial/index.php?controller=usuario&action=logout" title="Cerrar Sesión">
                    <button type="button" style="background:none; border:none; cursor:pointer;">
                        <img src="/ConcesionarioEspacial/public/images/avatar.png" alt="Cerrar Sesión"
                            style="width: 40px; height: 40px;">
                    </button>
                </a>
            <?php else: ?>
                <a href="/ConcesionarioEspacial/index.php?controller=usuario&action=login" title="Iniciar Sesión">
                    <button type="button" style="background:none; border:none; cursor:pointer;">
                        <img src="/ConcesionarioEspacial/public/images/avatar.png" alt="Iniciar Sesión"
                            style="width: 40px; height: 40px; filter: grayscale(100%);">
                    </button>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="contenido">