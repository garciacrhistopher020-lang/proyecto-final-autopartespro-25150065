
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$sql = "SELECT c.id_compra, c.fecha, c.total, c.estado,
               p.nombre AS proveedor,
               u.nombre AS usuario
        FROM compras c
        INNER JOIN proveedores p ON c.id_proveedor = p.id_proveedor
        INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
        ORDER BY c.fecha DESC";

$compras = $conexion->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-container" style="max-width:1100px;">
    <h1>Gestión de compras</h1>

    <p>
        <a href="crear.php">Registrar nueva compra</a>
        <a href="../../index.php">Volver al inicio</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Fecha</th>
                <th>Proveedor</th>
                <th>Usuario</th>
                <th>Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($compras) > 0): ?>
                <?php foreach ($compras as $compra): ?>
                    <tr>
                        <td><?= $compra['id_compra'] ?></td>
                        <td><?= htmlspecialchars($compra['fecha']) ?></td>
                        <td><?= htmlspecialchars($compra['proveedor']) ?></td>
                        <td><?= htmlspecialchars($compra['usuario']) ?></td>
                        <td>$<?= number_format($compra['total'], 2) ?></td>
                        <td><?= htmlspecialchars($compra['estado']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Todavía no hay compras registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
