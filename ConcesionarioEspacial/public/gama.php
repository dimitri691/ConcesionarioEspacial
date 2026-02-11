<?php
session_start();

require_once '../autoload.php';

$naveModel = new Nave();

$naves = $naveModel->listar();


?>
<?php
require_once __DIR__ . '/../views/layout/header.php';
?>
<div class="main">
    <?php
    $navesPorCategoria = [];
    foreach ($naves as $nave) {
        $navesPorCategoria[$nave['categoria_nombre']][] = $nave;
    }
    ?>
    <h1>NUESTRA GAMA</h1>
    <?php
    foreach ($navesPorCategoria as $categoria => $navesCat): ?>
        <h2>
            <?= $categoria; ?>
        </h2>
        <div class="grid-naves">
            <?php foreach ($navesCat as $nave): ?>
                <div class="nave-card">
                    <img src="../uploads/<?= $nave['imagen']; ?>" alt="<?= $nave['nombre']; ?>">
                    <div class="nave-card-info">
                        <h3>
                            <?= $nave['nombre']; ?>
                        </h3>
                        <br>
                        <p>Precio:
                            <?= $nave['precio']; ?> €
                        </p>
                        <a class="button-space" href="nave.php?id=<?= $nave['id']; ?>">Descubrir </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../views/layout/footer.php'; ?>