<?php
session_start();
require_once '../autoload.php';

$naveModel = new Nave();

$novedades = $naveModel->listarNovedades();

$naves = $naveModel->listarDisponibles();
?>
<?php
require_once __DIR__ . '/../views/layout/header.php';
?>
<script>
    window.onload = function () {
        const track = document.querySelector(".carousel-track");
        const slides = document.querySelectorAll(".carousel-track img");
        const prevBtn = document.querySelector(".prev");
        const nextBtn = document.querySelector(".next");
        const textoTitulo = document.querySelector(".carousel-texto h2");
        const textoParrafo = document.querySelector(".carousel-texto p");

        let index = 0;
        const slideWidth = slides[0].clientWidth;

        // Inicializar texto
        function updateTexto() {
            const currentSlide = slides[index];
            textoTitulo.textContent = currentSlide.dataset.nombre;
            textoParrafo.textContent = currentSlide.dataset.descripcion;
        }

        function updateCarousel() {
            track.style.transform = `translateX(-${index * slideWidth}px)`;
            updateTexto(); // actualizar el texto cada vez que cambie la imagen
        }

        nextBtn.addEventListener("click", () => {
            index++;
            if (index >= slides.length) index = 0;
            updateCarousel();
        });

        prevBtn.addEventListener("click", () => {
            index--;
            if (index < 0) index = slides.length - 1;
            updateCarousel();
        });

        // inicializa el primer texto
        updateTexto();
    };
</script>


<div class="contenido">
    <div class="carousel">
        <button class="prev">❮</button>

        <div class="carousel-track">
            <?php foreach ($novedades as $nave): ?>
                <img src="../uploads/<?= $nave['imagen']; ?>" alt="<?= $nave['nombre']; ?>" data-id="<?= $nave['id']; ?>"
                    data-nombre="<?= $nave['nombre']; ?>" data-descripcion="<?= $nave['descripcion']; ?>">
            <?php endforeach; ?>

        </div>

        <div class="carousel-texto">
            <h2 class="glow"></h2>
            <br>
            <p></p>
            <a class="button-space" href="nave.php?id=<?= $nave['id']; ?>">Descubrir </a>
        </div>

        <button class="next">❯</button>
    </div>



    <div class="container">
        <?php foreach ($naves as $i => $nave):
            $classNave = ($i % 2 == 0) ? 'nave' : 'nave2';
            $classImagen = ($i % 2 == 0) ? 'nave-imagen' : 'nave2-imagen';
            $classTexto = ($i % 2 == 0) ? 'nave-texto' : 'nave2-texto';
            ?>
            <div class="<?= $classNave ?>">
                <div class="<?= $classImagen ?>">
                    <img src="../uploads/<?= $nave['imagen']; ?>" alt="<?= $nave['nombre']; ?>">
                </div>
                <div class="<?= $classTexto ?>">
                    <h2 class="glow">
                        <?= $nave['nombre']; ?>
                    </h2>
                    <br>
                    <p>
                        <?= $nave['descripcion']; ?>
                    </p>
                    <br>
                    <a class="button-space" href="nave.php?id=<?= $nave['id']; ?>">Más información</a>
                </div>
            </div>
        <?php endforeach; ?>

    <?php
    require_once __DIR__ . '/../views/layout/footer.php';
    ?>