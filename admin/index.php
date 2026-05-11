<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

// Solo el admin puede entrar aquí
// Si no está logueado o no es admin redirige al login
if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "admin") {
    header("location: ../login.html");
    exit();
}

include("../php/conexion.php");

// Obtenemos todos los usuarios
$stmtUsuarios = $conexion->query("SELECT id, nombre, apellidos, email, telefono, rol, plan_id, fecha_reg FROM usuarios ORDER BY fecha_reg DESC");
$usuarios = $stmtUsuarios->fetchAll();

// Obtenemos todos los productos
$stmtProductos = $conexion->query("SELECT id, nombre, marca, precio, stock, categoria, activo FROM productos ORDER BY categoria, nombre");
$productos = $stmtProductos->fetchAll();
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panel Admin - JACEFIT</title>
    <link rel="icon" type="image/x-icon" href="../imagenes/favicon.png" />
    <link href="../css-boost/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <script defer src="../js-boost/bootstrap.bundle.min.js"></script>
    <script defer src="admin.js"></script>
    <style>
        body {
            background: #f8f9fa;
        }

        .admin-header {
            background: #2c3e50;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            font-size: 1.4rem;
            margin: 0;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 500;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .badge-admin {
            background: #e74c3c;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .badge-cliente {
            background: #3498db;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .badge-activo {
            background: #27ae60;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .badge-inactivo {
            background: #e74c3c;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .table th {
            background: #f1f3f4;
            font-size: 13px;
            font-weight: 500;
        }

        .table td {
            font-size: 13px;
            vertical-align: middle;
        }

        .btn-sm {
            font-size: 12px;
        }
    </style>
</head>

<body>

    <!-- Cabecera -->
    <div class="admin-header">
        <h1><i class="fas fa-shield-alt me-2"></i>Panel de Administración — JaceFit</h1>
        <a href="../php/cerrar_sesion.php" class="btn btn-outline-light btn-sm">
            <i class="fas fa-sign-out-alt me-1"></i>Cerrar sesión
        </a>
    </div>

    <div class="container-fluid py-4 px-4">

        <!-- ESTADÍSTICAS RÁPIDAS -->

        <div class="row g-3 mb-4 justify-content-center">
            <div class="col-md-4 col-sm-6">
                <div class="card text-center p-3 shadow-sm">
                    <h2 class="fw-bold text-primary"><?= count($usuarios) ?></h2>
                    <p class="text-muted mb-0 small"><i class="fas fa-users me-1"></i>Usuarios registrados</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card text-center p-3 shadow-sm">
                    <h2 class="fw-bold text-success"><?= count($productos) ?></h2>
                    <p class="text-muted mb-0 small"><i class="fas fa-box me-1"></i>Productos en tienda</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card text-center p-3 shadow-sm">
                    <h2 class="fw-bold text-warning">
                        <?= count(array_filter($usuarios, fn($u) => $u['plan_id'] > 0)) ?>
                    </h2>
                    <p class="text-muted mb-0 small"><i class="fas fa-crown me-1"></i>Usuarios con suscripción</p>
                </div>
            </div>
        </div>

        <!-- TABLA USUARIOS -->
        <div class="card mb-4">
            <div class="card-body">
                <p class="section-title"><i class="fas fa-users me-2"></i>Usuarios registrados</p>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Rol</th>
                                <th>Suscripción</th>
                                <th>Fecha registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $u): ?>
                                <tr>
                                    <td><?= $u['id'] ?></td>
                                    <td><?= htmlspecialchars($u['nombre'] . ' ' . $u['apellidos']) ?></td>
                                    <td><?= htmlspecialchars($u['email']) ?></td>
                                    <td><?= $u['telefono'] ?: '—' ?></td>
                                    <td>
                                        <span class="badge-<?= $u['rol'] ?>">
                                            <?= ucfirst($u['rol']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= $u['plan_id'] > 0
                                            ? '<span class="badge-activo">Plan ' . $u['plan_id'] . '</span>'
                                            : '<span class="text-muted">Sin plan</span>' ?>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($u['fecha_reg'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TABLA PRODUCTOS -->
        <div class="card mb-4">
            <div class="card-body">
                <p class="section-title"><i class="fas fa-box me-2"></i>Productos</p>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Marca</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <!-- <th>Estado</th> -->
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $p): ?>
                                <tr id="fila-<?= $p['id'] ?>">
                                    <td><?= $p['id'] ?></td>
                                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                                    <td><?= htmlspecialchars($p['marca']) ?></td>
                                    <td><?= ucfirst($p['categoria']) ?></td>
                                    <td>
                                        <span id="precio-<?= $p['id'] ?>">
                                            <?= number_format($p['precio'], 2, ',', '.') ?>€
                                        </span>
                                    </td>
                                    <td>
                                        <span id="stock-<?= $p['id'] ?>">
                                            <?= $p['stock'] ?>
                                        </span>
                                    </td>
                                    <!-- <td>
                                        <span class="badge-<?= $p['activo'] ? 'activo' : 'inactivo' ?>">
                                            <?= $p['activo'] ? 'Activo' : 'Inactivo' ?>
                                        </span>
                                    </td> -->
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm"
                                            onclick="abrirEditar(<?= $p['id'] ?>, <?= $p['precio'] ?>, <?= $p['stock'] ?>)">
                                            <i class="fas fa-edit me-1"></i>Editar
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Modal editar producto -->
    <div class="modal fade" id="modalEditar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-id" />
                    <div class="mb-3">
                        <label class="form-label">Precio (€)</label>
                        <input type="number" class="form-control" id="edit-precio" step="0.01" min="0" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" class="form-control" id="edit-stock" min="0" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarCambios()">Guardar cambios</button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>