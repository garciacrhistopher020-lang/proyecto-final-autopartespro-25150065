
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$sql = "SELECT v.id_venta, v.fecha, v.total, v.metodo_pago, v.estado,
               c.nombre AS cliente,
               u.nombre AS vendedor
        FROM ventas v
        LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
        INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
        ORDER BY v.fecha DESC";

$ventas = $conexion->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-container" style="max-width:1100px;">
    <h1>Gestión de ventas</h1>

    <p>
        <a href="crear.php">Registrar nueva venta</a>
        <a href="../../index.php">Volver al inicio</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Vendedor</th>
                <th>Total</th>
                <th>Método de pago</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($ventas) > 0): ?>
                <?php foreach ($ventas as $venta): ?>
                    <tr>
                        <td><?= $venta['id_venta'] ?></td>
                        <td><?= htmlspecialchars($venta['fecha']) ?></td>
                        <td><?= htmlspecialchars($venta['cliente'] ?? 'Público general') ?></td>
                        <td><?= htmlspecialchars($venta['vendedor']) ?></td>
                        <td>$<?= number_format($venta['total'], 2) ?></td>
                        <td><?= htmlspecialchars($venta['metodo_pago']) ?></td>
                        <td><?= htmlspecialchars($venta['estado']) ?></td>
                        <td>
    <?php if ($venta['estado'] === 'completada'): ?>
        <a href="cancelar.php?id=<?= $venta['id_venta'] ?>" style="color:#f87171;">
            Cancelar
        </a>
    <?php else: ?>
        Cancelada
    <?php endif; ?>
</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">Todavía no hay ventas registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
