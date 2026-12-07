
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

$id_cliente = !empty($_POST['id_cliente']) ? (int) $_POST['id_cliente'] : null;
$id_pieza = (int) ($_POST['id_pieza'] ?? 0);
$cantidad = (int) ($_POST['cantidad'] ?? 0);
$metodo_pago = $_POST['metodo_pago'] ?? '';

$metodos = ['efectivo', 'tarjeta', 'transferencia'];

if ($id_pieza <= 0 || $cantidad <= 0 || !in_array($metodo_pago, $metodos, true)) {
    die('Los datos de la venta no son válidos.');
}

try {
    $conexion->beginTransaction();

    if ($id_cliente !== null) {
        $stmt = $conexion->prepare(
            "SELECT id_cliente FROM clientes WHERE id_cliente = ? AND activo = 1"
        );
        $stmt->execute([$id_cliente]);

        if (!$stmt->fetch()) {
            throw new Exception('El cliente seleccionado no está disponible.');
        }
    }

    $stmt = $conexion->prepare(
        "SELECT id_pieza, nombre, precio_venta, stock
         FROM piezas
         WHERE id_pieza = ? AND activo = 1
         FOR UPDATE"
    );
    $stmt->execute([$id_pieza]);
    $pieza = $stmt->fetch();

    if (!$pieza) {
        throw new Exception('La autoparte seleccionada no existe.');
    }

    if ($cantidad > $pieza['stock']) {
        throw new Exception('No hay suficientes existencias para realizar la venta.');
    }

    $precio = (float) $pieza['precio_venta'];
    $total = $precio * $cantidad;

    $stmt = $conexion->prepare(
        "INSERT INTO ventas
         (id_cliente, id_usuario, fecha, total, metodo_pago, estado)
         VALUES (?, ?, NOW(), ?, ?, 'completada')"
    );

    $stmt->execute([
        $id_cliente,
        $_SESSION['usuario']['id'],
        $total,
        $metodo_pago
    ]);

    $id_venta = $conexion->lastInsertId();

    $stmt = $conexion->prepare(
        "INSERT INTO detalle_ventas
         (id_venta, id_pieza, cantidad, precio_unitario, subtotal)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $id_venta,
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

    die('No se pudo registrar la venta: ' . htmlspecialchars($e->getMessage()));
}
