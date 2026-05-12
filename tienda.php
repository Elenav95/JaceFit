<?php
session_start();
include("php/conexion.php");

$logueado = isset($_SESSION["id"]);
$favoritos_ids = [];
if ($logueado) {
  $stmt = $conexion->prepare("SELECT producto_id FROM favoritos WHERE usuario_id = ?");
  $stmt->execute([$_SESSION["id"]]);
  $favoritos_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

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

  <main class="tienda-main mb-5">
    <div class="container">
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-5 justify-content-center">
        <?php foreach ($productos as $p): ?>
          <div class="col">
            <a href="producto.php?id=<?= $p['id'] ?>" class="product-card-link">
              <div class="product-card shadow-blue">
                <div class="product-wishlist" onclick="toggleFavorito(event, <?= $p['id'] ?>)">
                  <i class="<?= in_array($p['id'], $favoritos_ids) ? 'fas' : 'far' ?> fa-heart" style="<?= in_array($p['id'], $favoritos_ids) ? 'color: #e74c3c;' : '' ?>"></i>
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
      <button class="close-cart" onclick="cerrarCartMenu()">&times;</button>
    </div>
    <div class="cart-body">
      <i class="fas fa-check-circle"></i>
      <h5>¡Producto añadido!</h5>
      <p>Has añadido un artículo a tu cesta de JACEFIT.</p>
    </div>
    <div class="cart-footer">
      <a href="carrito.html" class="btn btn-azul w-100 mb-2">Ver Carrito y Pagar</a>
      <button class="btn btn-outline-secondary w-100" onclick="cerrarCartMenu()">Seguir comprando</button>
    </div>
  </div>

  <div id="sidebarOverlay" class="sidebar-overlay" onclick="cerrarCartMenu()"></div>

  <div class="modal fade" id="modal-no-sesion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title fw-bold">
            <i class="fas fa-exclamation-circle text-warning me-2"></i>Iniciar sesión
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center py-3">
          <p class="mb-0 fs-6">
            Necesitas iniciar sesión o registrarte para añadir productos a favoritos.
          </p>
        </div>
        <div class="modal-footer border-0 justify-content-center gap-3 pb-4">
          <a href="login.html" class="btn btn-azul px-4">Iniciar Sesión</a>
          <a href="signup.html" class="btn btn-outline-secondary px-4">Registrarse</a>
        </div>
      </div>
    </div>
  </div>

  <footer id="footer"></footer>
</body>

</html>