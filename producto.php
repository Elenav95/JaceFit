<?php
include("php/conexion.php");

// se recoge el ID del producto de la URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// si no hay id se redirige a tienda
if (!$id) {
  header("location: tienda.php");
  exit();
}

// buscar el prducto en la base de datos
$stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ? AND activo = 1");
$stmt->execute([$id]);
$producto = $stmt->fetch();

// Si no existe el producto se redirige a tienda
if (!$producto) {
  header("location: tienda.php");
  exit();
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($producto['nombre']) ?> - JACEFIT</title>
  <link rel="icon" type="image/x-icon" href="imagenes/favicon.png" />
  <link rel="stylesheet" href="css/style.css" />
  <link href="css-boost/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/menu.css" />
  <link rel="stylesheet" href="css/footer.css" />
  <link rel="stylesheet" href="css/producto.css" />
  <link rel="stylesheet" href="css/tienda.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="js-boost/bootstrap.bundle.min.js"></script>
  <script defer src="js/menu.js"></script>
  <script defer src="js/footer.js"></script>
  <script defer src="js/producto.js"></script>
</head>

<body>
  <div class="bg-primary-subtle text-center">
    <p class="font-monospace">ENVÍOS DESDE 45€ | ELIGE TU PLAN DE SUSCRIPCIÓN</p>
  </div>

  <nav id="menu"></nav>

  <header class="tienda-header">
    <h1 class="tienda-titulo">Tienda</h1>
  </header>

  <main class="producto-main">
    <div class="container">
      <div class="producto-container">
        <div class="producto-imagen">
          <img src="<?= htmlspecialchars($producto['imagen']) ?>"
            alt="<?= htmlspecialchars($producto['nombre']) ?>" />
        </div>

        <div class="producto-info">
          <span class="producto-marca"><?= htmlspecialchars($producto['marca']) ?></span>
          <h1 class="producto-titulo"><?= htmlspecialchars($producto['nombre']) ?></h1>
          <p class="producto-precio"><?= number_format($producto['precio'], 2, ',', '.') ?>€</p>

          <div class="producto-acciones">
            <div class="quantity-selector">
              <label for="cantidad">Cantidad:</label>
              <div class="quantity-controls">
                <button class="quantity-btn" id="decrease">
                  <i class="fas fa-minus"></i>
                </button>
                <input type="number" id="cantidad" class="quantity-input" value="1" min="1" max="99" />
                <button class="quantity-btn" id="increase">
                  <i class="fas fa-plus"></i>
                </button>
              </div>
            </div>
            <button class="btn btn-azul btn-anadir"
              data-id="<?= $producto['id'] ?>"
              data-nombre="<?= htmlspecialchars($producto['nombre']) ?>"
              data-precio="<?= $producto['precio'] ?>"
              data-imagen="<?= htmlspecialchars($producto['imagen']) ?>">
              <i class="fas fa-shopping-cart me-2"></i>Añadir al carrito
            </button>
          </div>

          <p class="producto-descripcion"><?= htmlspecialchars($producto['descripcion']) ?></p>

          <div class="accordion-container">

            <!-- Más información -->
            <?php if ($producto['mas_informacion']): ?>
              <div class="accordion-item">
                <button class="accordion-header" aria-expanded="false">
                  <span>Más información</span>
                  <i class="fas fa-chevron-down accordion-icon"></i>
                </button>
                <div class="accordion-content">
                  <div class="accordion-inner">
                    <?= $producto['mas_informacion'] ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <!-- Ingredientes — solo si existe -->
            <?php if ($producto['ingredientes']): ?>
              <div class="accordion-item">
                <button class="accordion-header" aria-expanded="false">
                  <span>Ingredientes</span>
                  <i class="fas fa-chevron-down accordion-icon"></i>
                </button>
                <div class="accordion-content">
                  <div class="accordion-inner">
                    <?= $producto['ingredientes'] ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- SECCIÓN DE VALORACIONES -->
  <section class="valoraciones-section">
    <div class="container">
      <h2 class="valoraciones-titulo">Valoraciones de producto</h2>

      <div class="valoracion-formulario">
        <p class="valoracion-invito">¿Quieres dejar un comentario?</p>
        <div class="form-grupo">
          <label class="form-label">Tu puntuación:</label>
          <div class="estrellas-selector">
            <i class="far fa-star" data-valor="1"></i>
            <i class="far fa-star" data-valor="2"></i>
            <i class="far fa-star" data-valor="3"></i>
            <i class="far fa-star" data-valor="4"></i>
            <i class="far fa-star" data-valor="5"></i>
          </div>
        </div>
        <div class="form-grupo">
          <label class="form-label">Tu valoración:</label>
          <textarea class="form-textarea" placeholder="Escribe tu opinión sobre el producto..."></textarea>
        </div>
        <button class="btn btn-azul btn-enviar">
          <i class="fas fa-paper-plane me-2"></i>Enviar
        </button>
      </div>

      <div class="valoraciones-resumen">
        <div class="resumen-nota">
          <span class="nota-grande">4.5</span>
          <div class="nota-detalles">
            <div class="estrellas">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </div>
            <span class="total-valoraciones">124 valoraciones</span>
          </div>
        </div>
      </div>

      <div class="valoraciones-lista">
        <div class="valoracion-item">
          <div class="valoracion-header">
            <div class="valoracion-estrellas">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
          <p class="valoracion-texto">Excelente producto, lo uso después de cada entrenamiento y los resultados se notan.</p>
          <div class="valoracion-meta">
            <span class="valoracion-autor">Carlos Martínez</span>
            <span class="valoracion-fecha">15/03/2026</span>
          </div>
        </div>

        <div class="valoracion-item">
          <div class="valoracion-header">
            <div class="valoracion-estrellas">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="far fa-star"></i>
            </div>
          </div>
          <p class="valoracion-texto">Muy buena relación calidad-precio.</p>
          <div class="valoracion-meta">
            <span class="valoracion-autor">María García</span>
            <span class="valoracion-fecha">10/03/2026</span>
          </div>
        </div>

        <div class="valoracion-item">
          <div class="valoracion-header">
            <div class="valoracion-estrellas">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
          </div>
          <p class="valoracion-texto">Llegó rápido y el producto es de primera calidad.</p>
          <div class="valoracion-meta">
            <span class="valoracion-autor">Pablo López</span>
            <span class="valoracion-fecha">05/03/2026</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer id="footer"></footer>
</body>

</html>





<!-- <!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proteína Whey Isolate - JACEFIT</title>
    <link rel="icon" type="image/x-icon" href="imagenes/favicon.png" />
    <link rel="stylesheet" href="css/style.css" />
    <link href="css-boost/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/menu.css" />
    <link rel="stylesheet" href="css/footer.css" />
    <link rel="stylesheet" href="css/producto.css" />
    <link rel="stylesheet" href="css/tienda.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <script defer src="js-boost/bootstrap.bundle.min.js"></script>
    <script defer src="js/menu.js"></script>
    <script defer src="js/footer.js"></script>
    <script defer src="js/producto.js"></script>
  </head>

  <body>
    <div class="bg-primary-subtle text-center">
      <p class="font-monospace">ENVÍOS DESDE 45€ | ELIGE TU PLAN DE SUSCRIPCIÓN</p>
    </div>

    <nav id="menu"></nav>

    <header class="tienda-header">
      <h1 class="tienda-titulo">Tienda</h1>
    </header>

    <main class="producto-main">
      <div class="container">
        <div class="producto-container">
          <div class="producto-imagen">
            <img src="imagenes/entrada1.webp" alt="Proteína Whey Isolate" />
          </div>

          <div class="producto-info">
            <span class="producto-marca">Optimum Nutrition</span>
            <h1 class="producto-titulo">Proteína Whey Isolate</h1>
            <p class="producto-precio">49,99€</p>

            <div class="producto-acciones">
              <div class="quantity-selector">
                <label for="cantidad">Cantidad:</label>
                <div class="quantity-controls">
                  <button class="quantity-btn" id="decrease">
                    <i class="fas fa-minus"></i>
                  </button>
                  <input type="number" id="cantidad" class="quantity-input" value="1" min="1" max="99" />
                  <button class="quantity-btn" id="increase">
                    <i class="fas fa-plus"></i>
                  </button>
                </div>
              </div>
              <button class="btn btn-azul btn-anadir">
                <i class="fas fa-shopping-cart me-2"></i>Añadir al carrito
              </button>
            </div>

            <p class="producto-descripcion">
              Proteína whey isolate de alta calidad, ideal para la recuperación muscular después del entrenamiento. Sin
              saborizantes artificiales.
            </p>

            <div class="accordion-container">
              <div class="accordion-item">
                <button class="accordion-header" aria-expanded="false">
                  <span>Más información</span>
                  <i class="fas fa-chevron-down accordion-icon"></i>
                </button>
                <div class="accordion-content">
                  <div class="accordion-inner">
                    <p><strong>Marca:</strong> Optimum Nutrition</p>
                    <p><strong>Formato:</strong> Polvo</p>
                    <p><strong>Peso:</strong> 907g (2 lbs)</p>
                    <p><strong>Sabores disponibles:</strong> Chocolate, Vainilla, Fresa</p>
                    <p><strong>Porciones por contenedor:</strong> 30</p>
                    <p>
                      Proteína whey isolate de la más alta calidad, especialmente formulada para atletas y deportistas
                      que buscan maximizar su recuperación muscular. Cada dosis proporciona 25g de proteína de alto
                      valor biológico.
                    </p>
                  </div>
                </div>
              </div>

              <div class="accordion-item">
                <button class="accordion-header" aria-expanded="false">
                  <span>Ingredientes</span>
                  <i class="fas fa-chevron-down accordion-icon"></i>
                </button>
                <div class="accordion-content">
                  <div class="accordion-inner">
                    <p><strong>Ingredientes principales:</strong></p>
                    <p>
                      Proteína de suero de leche isolate, Lecitina de girasol, Aromas naturales, Edulcorantes naturales,
                      Sales de magnesio.
                    </p>
                    <p><strong>Información nutricional por 100g:</strong></p>
                    <p>Calorías: 375 kcal</p>
                    <p>Proteínas: 90g</p>
                    <p>Carbohidratos: 2g</p>
                    <p>Grasas: 1.5g</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- SECCIÓN DE VALORACIONES -->

<section class="valoraciones-section">
  <div class="container">
    <h2 class="valoraciones-titulo">Valoraciones de producto</h2>

    <div class="valoracion-formulario">
      <p class="valoracion-invito">¿Quieres dejar un comentario?</p>

      <div class="form-grupo">
        <label class="form-label">Tu puntuación:</label>
        <div class="estrellas-selector">
          <i class="far fa-star" data-valor="1"></i>
          <i class="far fa-star" data-valor="2"></i>
          <i class="far fa-star" data-valor="3"></i>
          <i class="far fa-star" data-valor="4"></i>
          <i class="far fa-star" data-valor="5"></i>
        </div>
      </div>

      <div class="form-grupo">
        <label class="form-label">Tu valoración:</label>
        <textarea class="form-textarea" placeholder="Escribe tu opinión sobre el producto..."></textarea>
      </div>

      <button class="btn btn-azul btn-enviar"><i class="fas fa-paper-plane me-2"></i>Enviar</button>
    </div>

    <div class="valoraciones-resumen">
      <div class="resumen-nota">
        <span class="nota-grande">4.5</span>
        <div class="nota-detalles">
          <div class="estrellas">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
          </div>
          <span class="total-valoraciones">124 valoraciones</span>
        </div>
      </div>
    </div>

    <div class="valoraciones-lista">
      <div class="valoracion-item">
        <div class="valoracion-header">
          <div class="valoracion-estrellas">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
        </div>
        <p class="valoracion-texto">
          Excelente producto, lo uso después de cada entrenamiento y los resultados se notan. Sabor muy bueno y se
          disuelve perfectamente.
        </p>
        <div class="valoracion-meta">
          <span class="valoracion-autor">Carlos Martínez</span>
          <span class="valoracion-fecha">15/03/2026</span>
        </div>
      </div>

      <div class="valoracion-item">
        <div class="valoracion-header">
          <div class="valoracion-estrellas">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="far fa-star"></i>
          </div>
        </div>
        <p class="valoracion-texto">
          Muy buena relación calidad-precio. Solo le quito una estrella porque el sabor a vainilla podría ser más
          intenso.
        </p>
        <div class="valoracion-meta">
          <span class="valoracion-autor">María García</span>
          <span class="valoracion-fecha">10/03/2026</span>
        </div>
      </div>

      <div class="valoracion-item">
        <div class="valoracion-header">
          <div class="valoracion-estrellas">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
        </div>
        <p class="valoracion-texto">
          Llegó rápido y el producto es de primera calidad. Ya es mi tercera compra de este suplemento.
        </p>
        <div class="valoracion-meta">
          <span class="valoracion-autor">Pablo López</span>
          <span class="valoracion-fecha">05/03/2026</span>
        </div>
      </div>
    </div>
  </div>
</section>

<footer id="footer"></footer>
</body>

</html> -->