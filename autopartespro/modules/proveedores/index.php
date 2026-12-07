
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$sql = "SELECT * FROM proveedores WHERE activo = 1 ORDER BY nombre";
$proveedores = $conexion->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proveedores | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<h1>Gestión de proveedores</h1>

<a href="crear.php">Registrar proveedor</a>
<a href="../../index.php">Volver al inicio</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($proveedores) > 0): ?>
            <?php foreach ($proveedores as $proveedor): ?>
                <tr>
                    <td><?= htmlspecialchars($proveedor['nombre']) ?></td>
                    <td><?= htmlspecialchars($proveedor['telefono'] ?? '') ?></td>
                    <td><?= htmlspecialchars($proveedor['correo'] ?? '') ?></td>
                    <td><?= htmlspecialchars($proveedor['direccion'] ?? '') ?></td>
                    <td>
                        <a href="editar.php?id=<?= $proveedor['id_proveedor'] ?>">Editar</a>
                        <a href="desactivar.php?id=<?= $proveedor['id_proveedor'] ?>">Desactivar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No hay proveedores registrados.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
