
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conexion->prepare("UPDATE proveedores SET activo = 0 WHERE id_proveedor = ?");
    $stmt->execute([$id]);

    header('Location: index.php');
    exit;
}

$stmt = $conexion->prepare("SELECT nombre FROM proveedores WHERE id_proveedor = ? AND activo = 1");
$stmt->execute([$id]);
$proveedor = $stmt->fetch();

if (!$proveedor) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Desactivar proveedor | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-container">
    <h1>Desactivar proveedor</h1>

    <p>¿Estás seguro de que deseas desactivar a
        <strong><?= htmlspecialchars($proveedor['nombre']) ?></strong>?
    </p>

    <form method="POST">
        <button type="submit">Confirmar desactivación</button>
    </form>

    <p><a href="index.php">Cancelar</a></p>
</div>

</body>
</html>
