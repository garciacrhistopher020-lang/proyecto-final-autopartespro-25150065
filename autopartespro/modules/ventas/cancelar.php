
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
    try {
        $conexion->beginTransaction();

        $stmt = $conexion->prepare(
            "SELECT estado FROM ventas WHERE id_venta = ? FOR UPDATE"
        );
        $stmt->execute([$id]);
        $venta = $stmt->fetch();

        if (!$venta || $venta['estado'] !== 'completada') {
            throw new Exception('La venta no existe o ya fue cancelada.');
        }

        $stmt = $conexion->prepare(
            "UPDATE ventas SET estado = 'cancelada' WHERE id_venta = ?"
        );
        $stmt->execute([$id]);

        $conexion->commit();

        header('Location: index.php');
        exit;

    } catch (Exception $e) {
        if ($conexion->inTransaction()) {
            $conexion->rollBack();
        }

        die('No se pudo cancelar la venta: ' . htmlspecialchars($e->getMessage()));
    }
}

$stmt = $conexion->prepare(
    "SELECT id_venta, total FROM ventas
     WHERE id_venta = ? AND estado = 'completada'"
);
$stmt->execute([$id]);
$venta = $stmt->fetch();

if (!$venta) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cancelar venta | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-container">
    <h1>Cancelar venta</h1>

    <p>¿Estás seguro de cancelar la venta número
        <strong>#<?= $venta['id_venta'] ?></strong>?
    </p>

    <p>Total: $<?= number_format($venta['total'], 2) ?></p>

    <form method="POST">
        <button type="submit">Confirmar cancelación</button>
    </form>

    <p><a href="index.php">Regresar</a></p>
</div>

</body>
</html>
