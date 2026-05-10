<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

$logueado = isset($_SESSION["id"]);
$favoritos = [];

if ($logueado) {
  include("php/conexion.php");

  $stmt = $conexion->prepare("
      SELECT p.id, p.nombre, p.precio, p.imagen
      FROM favoritos f
      JOIN productos p ON f.producto_id = p.id
      WHERE f.usuario_id = ?
      ORDER BY f.fecha DESC
  ");
  $stmt->execute([$_SESSION["id"]]);
  $favoritos = $stmt->fetchAll();
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>JACEFIT - Mis Favoritos</title>
  <link rel="icon" type="image/x-icon" href="imagenes/favicon.png" />
  <link rel="stylesheet" href="css/style.css" />
  <link href="css-boost/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/menu.css" />
  <link rel="stylesheet" href="css/footer.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="css/favoritos.css" />
  <script defer src="js-boost/bootstrap.bundle.min.js"></script>
  <script defer src="js/menu.js"></script>
  <script defer src="js/footer.js"></script>
  <script defer src="js/favoritos.js"></script>
</head>

<body>
  <nav id="menu"></nav>

  <div class="container contenedor-favoritos mb-5">
    <h2 class="mb-4 fw-bold">
      <i class="fas fa-heart me-2" style="color: #e74c3c"></i>Mi lista de favoritos
    </h2>

    <?php if (!$logueado): ?>
      <div class="alert alert-info text-center py-3" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        Inicia sesión para guardar tus favoritos y acceder a ellos desde cualquier dispositivo.
        <a href="login.html" class="alert-link fw-bold ms-1">Iniciar sesión</a>
      </div>

    <?php elseif (empty($favoritos)): ?>
      <div class="mensaje-vacio" style="display: block;">
        <i class="fas fa-heart-broken fa-4x mb-3 text-muted"></i>
        <h3>Tu lista de favoritos está vacía</h3>
        <p>Explora la tienda y guarda tus productos favoritos.</p>
        <a href="tienda.php" class="btn btn-azul mt-3">IR A LA TIENDA</a>
      </div>

    <?php else: ?>
      <div id="contenido-favoritos" class="row g-4">
        <?php foreach ($favoritos as $p): ?>
          <div class="col-lg-3 col-md-4 col-6" id="fav-<?= $p['id'] ?>">
            <div class="tarjeta-favorito">
              <div class="imagen-favorito">
                <img src="<?= htmlspecialchars($p['imagen']) ?>"
                  alt="<?= htmlspecialchars($p['nombre']) ?>"
                  onerror="this.src='imagenes/entrada1.webp'" />
              </div>
              <button class="btn-eliminar"
                title="Quitar de favoritos"
                onclick="eliminarFavorito(<?= $p['id'] ?>)">
                <i class="fas fa-times"></i>
              </button>
              <div class="info-favorito">
                <a href="producto.php?id=<?= $p['id'] ?>">
                  <h5 class="nombre-producto"><?= htmlspecialchars($p['nombre']) ?></h5>
                </a>
                <span class="precio-producto">
                  <?= number_format($p['precio'], 2, ',', '.') ?>€
                </span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <footer id="footer"></footer>
</body>

</html>