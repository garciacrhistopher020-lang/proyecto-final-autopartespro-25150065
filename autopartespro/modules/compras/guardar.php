
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: crear.php');
    exit;
}

$id_proveedor = (int) ($_POST['id_proveedor'] ?? 0);
$id_pieza = (int) ($_POST['id_pieza'] ?? 0);
$cantidad = (int) ($_POST['cantidad'] ?? 0);
$precio = (float) ($_POST['precio_unitario'] ?? 0);

if ($id_proveedor <= 0 || $id_pieza <= 0 || $cantidad <= 0 || $precio <= 0) {
    die('Los datos de la compra no son válidos.');
}

try {
    $conexion->beginTransaction();

    $stmt = $conexion->prepare(
        "SELECT id_proveedor FROM proveedores
         WHERE id_proveedor = ? AND activo = 1"
    );
    $stmt->execute([$id_proveedor]);

    if (!$stmt->fetch()) {
        throw new Exception('El proveedor no está disponible.');
    }

    $stmt = $conexion->prepare(
        "SELECT id_pieza, nombre FROM piezas
         WHERE id_pieza = ? AND activo = 1
         FOR UPDATE"
    );
    $stmt->execute([$id_pieza]);
    $pieza = $stmt->fetch();

    if (!$pieza) {
        throw new Exception('La autoparte no está disponible.');
    }

    $total = $cantidad * $precio;

    $stmt = $conexion->prepare(
        "INSERT INTO compras
         (id_proveedor, id_usuario, fecha, total, estado)
         VALUES (?, ?, NOW(), ?, 'recibida')"
    );

    $stmt->execute([
        $id_proveedor,
        $_SESSION['usuario']['id'],
        $total
    ]);

    $id_compra = $conexion->lastInsertId();

    $stmt = $conexion->prepare(
        "INSERT INTO detalle_compras
         (id_compra, id_pieza, cantidad, precio_unitario, subtotal)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $id_compra,
        $id_pieza,
        $cantidad,
        $precio,
        $total
    ]);

    $conexion->commit();

    header('Location: index.php');
    exit;

} catch (Exception $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }

    die('No se pudo registrar la compra: ' . htmlspecialchars($e->getMessage()));
}
