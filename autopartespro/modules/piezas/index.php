
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca
        FROM piezas p
        INNER JOIN categorias c ON p.id_categoria = c.id_categoria
        INNER JOIN marcas m ON p.id_marca = m.id_marca
        WHERE p.activo = 1
        ORDER BY p.nombre";

$piezas = $conexion->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .contenido { max-width: 1200px; margin: 40px auto; padding: 20px; }
        .tabla { width: 100%; border-collapse: collapse; background: #1e293b; margin-top: 20px; }
        .tabla th, .tabla td { padding: 13px; border-bottom: 1px solid #334155; text-align: left; }
        .tabla th { color: #f97316; }
        .tabla tr:hover { background: #334155; }
        .bajo { color: #f87171; font-weight: bold; }
        .normal { color: #4ade80; }
        .boton { display: inline-block; background: #f97316; color: white; padding: 10px 16px; border-radius: 6px; text-decoration: none; }
        .volver { color: #f97316; text-decoration: none; }
        .tabla-contenedor { overflow-x: auto; }
    </style>
</head>
<body>

<div class="contenido">
    <a class="volver" href="../../index.php">← Volver al panel</a>

    <h1>Inventario de autopartes</h1>
    <p>Consulta de existencias y productos registrados</p>

    <a class="boton" href="crear.php">+ Agregar autoparte</a>

    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Marca</th>
                    <th>Precio compra</th>
                    <th>Precio venta</th>
                    <th>Existencias</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($piezas as $pieza): ?>
                <tr>
                    <td><?= htmlspecialchars($pieza['codigo']) ?></td>
                    <td><?= htmlspecialchars($pieza['nombre']) ?></td>
                    <td><?= htmlspecialchars($pieza['categoria']) ?></td>
                    <td><?= htmlspecialchars($pieza['marca']) ?></td>
                    <td>$<?= number_format($pieza['precio_compra'], 2) ?></td>
                    <td>$<?= number_format($pieza['precio_venta'], 2) ?></td>
                    <td class="<?= $pieza['stock'] <= $pieza['stock_minimo'] ? 'bajo' : 'normal' ?>">
                        <?= $pieza['stock'] ?>
                    </td>
                  <td>
    <a href="editar.php?id=<?= $pieza['id_pieza'] ?>" style="color:#fb923c;">
        Editar
    </a>

    <a href="desactivar.php?id=<?= $pieza['id_pieza'] ?>" style="color:#f87171; margin-left:10px;">
        Desactivar
    </a>
</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p>Total de autopartes: <?= count($piezas) ?></p>
</div>

</body>
</html>
