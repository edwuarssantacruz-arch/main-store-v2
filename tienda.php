<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$licores = db_all(
    "SELECT p.name, p.price, p.stock, p.image_url, s.name AS store
       FROM products p
       JOIN stores s ON s.id = p.store_id
      WHERE p.deleted_at IS NULL AND p.is_active = TRUE
        AND s.deleted_at IS NULL AND s.is_active = TRUE
      ORDER BY (p.stock > 0) DESC, p.created_at DESC
      LIMIT 6"
);
$noImage = BASE_URL . 'assets/img/no-image.svg';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Licores Los Parceros</title>

    <link rel="icon" type="image/png"
          href="assets/img/Main-Store-ICONO.png">

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/landing.css">

</head>

<body>

    <!-- MENÚ PRINCIPAL -->

    <header>

        <div class="logo">
            <i class="fa-solid fa-wine-bottle"></i>
            LOS <span>PARCEROS</span>
        </div>

        <nav>
            <a href="#inicio">Inicio</a>
            <a href="#categorias">Categorías</a>
            <a href="#licores">Licores</a>
            <a href="#nosotros">Nosotros</a>

            <a href="login.php" class="btn-login">
                Iniciar sesión
            </a>
        </nav>

    </header>


    <!-- PORTADA PRINCIPAL -->

    <section class="hero" id="inicio">

        <div class="hero-content">

            <h4>BIENVENIDOS A NUESTRA TIENDA</h4>

            <h1>
                LICORES <span>LOS PARCEROS</span>
            </h1>

            <p>
                Encuentra una selección de bebidas para tus
                celebraciones y ocasiones especiales.
                Calidad, variedad y buen servicio en un solo lugar.
            </p>

            <div class="hero-buttons">

                <a href="login.php" class="btn-gold">
                    <i class="fa-solid fa-user"></i>
                    Iniciar sesión
                </a>

                <a href="#categorias" class="btn-outline">
                    Ver categorías
                </a>

            </div>

        </div>

    </section>


    <!-- CATEGORÍAS -->

    <section class="categories" id="categorias">

        <h2 class="section-title">
            NUESTRAS <span>CATEGORÍAS</span>
        </h2>

        <p class="section-description">
            Conoce algunas de las categorías de nuestra tienda.
        </p>

        <div class="category-container">

            <div class="category">

                <i class="fa-solid fa-wine-bottle"></i>

                <h3>Aguardientes</h3>

                <p>
                    Variedad de aguardientes para diferentes ocasiones.
                </p>

            </div>

            <div class="category">

                <i class="fa-solid fa-whiskey-glass"></i>

                <h3>Whiskies</h3>

                <p>
                    Diferentes opciones de whisky para los amantes
                    de esta bebida.
                </p>

            </div>

            <div class="category">

                <i class="fa-solid fa-champagne-glasses"></i>

                <h3>Vinos y otros</h3>

                <p>
                    Encuentra diferentes bebidas para ocasiones especiales.
                </p>

            </div>

        </div>

    </section>


    <section class="products-section" id="licores">

        <h2 class="section-title">
            NUESTROS <span>LICORES</span>
        </h2>

        <p class="section-description">
            Algunos de los licores que encuentras en nuestra tienda.
        </p>

        <?php if (!$licores): ?>
            <p class="section-description">Muy pronto tendremos licores disponibles.</p>
        <?php else: ?>
            <div class="product-container">

                <?php foreach ($licores as $l): ?>
                    <div class="product">

                        <img src="<?= e(img_url($l['image_url']) ?: $noImage) ?>"
                             alt="<?= e($l['name']) ?>"
                             onerror="this.src='<?= $noImage ?>'">

                        <div class="product-body">
                            <span class="product-store">
                                <i class="fa-solid fa-store"></i> <?= e($l['store']) ?>
                            </span>

                            <h3><?= e($l['name']) ?></h3>

                            <div class="product-footer">
                                <span class="product-price"><?= money($l['price']) ?></span>
                                <?php if ($l['stock'] > 0): ?>
                                    <span class="product-tag available">Disponible</span>
                                <?php else: ?>
                                    <span class="product-tag sold-out">Agotado</span>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>

            </div>
        <?php endif; ?>

        <a href="login.php" class="btn-catalog">
            <i class="fa-solid fa-champagne-glasses"></i>
            Ver catálogo completo
        </a>

    </section>


    <!-- SOBRE NOSOTROS -->

    <section class="about" id="nosotros">

        <h2 class="section-title">
            SOBRE <span>NOSOTROS</span>
        </h2>

        <p>
            En Licores Los Parceros queremos ofrecer una experiencia
            sencilla y agradable para nuestros clientes.
            Nuestro objetivo es brindar variedad, buena atención
            y un servicio de calidad.
        </p>

    </section>


    <!-- PIE DE PÁGINA -->

    <footer>

        <h3>LICORES LOS PARCEROS</h3>

        <p>Tu tienda de licores de confianza.</p>

        <p>
            Prohibida la venta de bebidas alcohólicas a menores de 18 años.
            Consume responsablemente.
        </p>

    </footer>

</body>
</html>
