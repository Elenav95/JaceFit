<?php
include("php/conexion.php");

$categoria = $_GET['categoria'] ?? null;

// Si hay categoría se filtra, si no se muestran todos los products
if ($categoria && in_array($categoria, ['suplementos', 'material'])) {
  $stmt = $conexion->prepare("SELECT * FROM productos WHERE categoria = ? AND activo = 1");
  $stmt->execute([$categoria]);
} else {
  $categoria = null;
  $stmt = $conexion->query("SELECT * FROM productos WHERE activo = 1");
}

$productos = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>JACEFIT - Tienda</title>
  <link rel="icon" type="image/x-icon" href="imagenes/favicon.png" />
  <link rel="stylesheet" href="css/style.css" />
  <link href="css-boost/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/menu.css" />
  <link rel="stylesheet" href="css/footer.css" />
  <link rel="stylesheet" href="css/tienda.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="js-boost/bootstrap.bundle.min.js"></script>
  <script defer src="js/menu.js"></script>
  <script defer src="js/footer.js"></script>
  <script defer src="js/tienda.js"></script>
</head>

<body>
  <div class="bg-primary-subtle text-center">
    <p class="font-monospace">ENVÍOS DESDE 45€ | ELIGE TU PLAN DE SUSCRIPCIÓN</p>
  </div>

  <nav id="menu"></nav>

  <header class="tienda-header">
    <h1 class="tienda-titulo">Tienda</h1>
    <nav class="filter-bar">
      <a href="tienda.php"
        class="filter-btn <?= $categoria === null ? 'filter-active' : '' ?>">
        Todos
      </a>
      <a href="tienda.php?categoria=suplementos"
        class="filter-btn <?= $categoria === 'suplementos' ? 'filter-active' : '' ?>">
        Suplementos
      </a>
      <a href="tienda.php?categoria=material"
        class="filter-btn <?= $categoria === 'material' ? 'filter-active' : '' ?>">
        Material
      </a>
    </nav>
  </header>

  <main class="tienda-main">
    <div class="container">
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-5 justify-content-center">
        <?php foreach ($productos as $p): ?>
          <div class="col">
            <a href="producto.php?id=<?= $p['id'] ?>" class="product-card-link">
              <div class="product-card shadow-blue">
                <div class="product-wishlist" onclick="event.preventDefault()">
                  <i class="far fa-heart"></i>
                </div>
                <div class="product-image">
                  <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>" />
                </div>
                <div class="product-content">
                  <h3 class="product-name"><?= htmlspecialchars($p['nombre']) ?></h3>
                  <p class="product-brand"><?= htmlspecialchars($p['marca']) ?></p>
                  <div class="product-footer">
                    <span class="product-price"> <?= number_format($p['precio'], 2, ',', '.') ?>€ </span>
                    <span class="btn btn-add-cart btn-azul" onclick="openCartMenu(event)"
                      data-nombre="<?= htmlspecialchars($p['nombre']) ?>"
                      data-precio="<?= $p['precio'] ?>"
                      data-imagen="<?= htmlspecialchars($p['imagen']) ?>">
                      <i class="fas fa-shopping-cart me-2"></i>Añadir
                    </span>
                  </div>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach; ?> <?php if (empty($productos)): ?>
          <div class="col-12 text-center py-5">
            <p class="text-muted">No hay productos disponibles en esta categoría.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <div id="cartSidebar" class="cart-sidebar">
    <div class="cart-header">
      <h4>Tu Carrito</h4>
      <button class="close-cart" onclick="closeCartMenu()">&times;</button>
    </div>
    <div class="cart-body">
      <i class="fas fa-check-circle"></i>
      <h5>¡Producto añadido!</h5>
      <p>Has añadido un artículo a tu cesta de JACEFIT.</p>
    </div>
    <div class="cart-footer">
      <a href="carrito.html" class="btn btn-azul w-100 mb-2">Ver Carrito y Pagar</a>
      <button class="btn btn-outline-secondary w-100" onclick="closeCartMenu()">Seguir comprando</button>
    </div>
  </div>

  <div id="sidebarOverlay" class="sidebar-overlay" onclick="closeCartMenu()"></div>

  <footer id="footer"></footer>
</body>

</html>

<!-- <!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>JACEFIT - Tienda</title>
    <link rel="icon" type="image/x-icon" href="imagenes/favicon.png" />
    <link rel="stylesheet" href="css/style.css" />
    <link href="css-boost/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/menu.css" />
    <link rel="stylesheet" href="css/footer.css" />
    <link rel="stylesheet" href="css/tienda.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <script defer src="js-boost/bootstrap.bundle.min.js"></script>
    <script defer src="js/menu.js"></script>
    <script defer src="js/footer.js"></script>
    <script defer src="js/tienda.js"></script>


  </head>

  <body>
    <div class="bg-primary-subtle text-center">
      <p class="font-monospace">ENVÍOS DESDE 45€ | ELIGE TU PLAN DE SUSCRIPCIÓN</p>
    </div>

    <nav id="menu"></nav>

    <header class="tienda-header">
      <h1 class="tienda-titulo">Tienda</h1>
      <nav class="filter-bar">
        <a href="#" class="filter-btn filter-active">Suplementos</a>
        <a href="#" class="filter-btn">Material</a>
      </nav>
    </header>

    <main class="tienda-main">
      <div class="container">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-5 justify-content-center">
          <div class="col">
            <a href="producto.html" class="product-card-link">
              <div class="product-card shadow-blue">
                <div class="product-wishlist" onclick="event.preventDefault()">
                  <i class="far fa-heart"></i>
                </div>
                <div class="product-image">
                  <img src="imagenes/entrada1.webp" alt="Proteína Whey Isolate" />
                </div>
                <div class="product-content">
                  <h3 class="product-name">Proteína Whey Isolate</h3>
                  <p class="product-brand">Optimum Nutrition</p>
                  <div class="product-footer">
                    <span class="product-price">49,99€</span>
                    <span class="btn btn-add-cart btn-azul" onclick="openCartMenu(event)">
                      <i class="fas fa-shopping-cart me-2"></i>Añadir
                    </span>
                  </div>
                </div>
              </div>
            </a>
          </div>

          <div class="col">
            <a href="producto.html" class="product-card-link">
              <div class="product-card shadow-blue">
                <div class="product-wishlist" onclick="event.preventDefault()">
                  <i class="far fa-heart"></i>
                </div>
                <div class="product-image">
                  <img src="imagenes/entrada2.webp" alt="Creatina Monohidrato" />
                </div>
                <div class="product-content">
                  <h3 class="product-name">Creatina Monohidrato</h3>
                  <p class="product-brand">MyProtein</p>
                  <div class="product-footer">
                    <span class="product-price">29,99€</span>
                    <span class="btn btn-add-cart btn-azul" onclick="openCartMenu(event)">
                      <i class="fas fa-shopping-cart me-2"></i>Añadir
                    </span>
                  </div>
                </div>
              </div>
            </a>
          </div>

          <div class="col">
            <a href="producto.html" class="product-card-link">
              <div class="product-card shadow-blue">
                <div class="product-wishlist" onclick="event.preventDefault()">
                  <i class="far fa-heart"></i>
                </div>
                <div class="product-image">
                  <img src="imagenes/entrada3.webp" alt="BCAA Recovery" />
                </div>
                <div class="product-content">
                  <h3 class="product-name">BCAA Recovery</h3>
                  <p class="product-brand">Scivation</p>
                  <div class="product-footer">
                    <span class="product-price">34,99€</span>
                    <span class="btn btn-add-cart btn-azul" onclick="openCartMenu(event)">
                      <i class="fas fa-shopping-cart me-2"></i>Añadir
                    </span>
                  </div>
                </div>
              </div>
            </a>
          </div>

          <div class="col">
            <a href="producto.html" class="product-card-link">
              <div class="product-card shadow-blue">
                <div class="product-wishlist" onclick="event.preventDefault()">
                  <i class="far fa-heart"></i>
                </div>
                <div class="product-image">
                  <img src="imagenes/entrada4.webp" alt="Pre-Entreno NitraVolt" />
                </div>
                <div class="product-content">
                  <h3 class="product-name">Pre-Entreno NitraVolt</h3>
                  <p class="product-brand">C4</p>
                  <div class="product-footer">
                    <span class="product-price">39,99€</span>
                    <span class="btn btn-add-cart btn-azul" onclick="openCartMenu(event)">
                      <i class="fas fa-shopping-cart me-2"></i>Añadir
                    </span>
                  </div>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </main>

    <div id="cartSidebar" class="cart-sidebar">
      <div class="cart-header">
        <h4>Tu Carrito</h4>
        <button class="close-cart" onclick="closeCartMenu()">&times;</button>
      </div>
      <div class="cart-body">
        <i class="fas fa-check-circle"></i>
        <h5>¡Producto añadido!</h5>
        <p>Has añadido un artículo a tu cesta de JACEFIT.</p>
      </div>
      <div class="cart-footer">
        <a href="carrito.html" class="btn btn-azul w-100 mb-2">Ver Carrito y Pagar</a>
        <button class="btn btn-outline-secondary w-100" onclick="closeCartMenu()">Seguir comprando</button>
      </div>
    </div>

    <div id="sidebarOverlay" class="sidebar-overlay" onclick="closeCartMenu()"></div>

    <footer id="footer"></footer>


  </body>
</html> -->