
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$clientes = $conexion->query(
    "SELECT id_cliente, nombre FROM clientes ORDER BY nombre"
)->fetchAll();

$piezas = $conexion->query(
    "SELECT id_pieza, codigo, nombre, precio_venta, stock
     FROM piezas
     WHERE activo = 1 AND stock > 0
     ORDER BY nombre"
)->fetchAll();

$error = '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar venta | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-container" style="max-width:600px;">
    <h1>Registrar venta</h1>

    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="guardar.php">

        <label>Cliente</label>
        <select name="id_cliente">
            <option value="">Público general</option>
            <?php foreach ($clientes as $cliente): ?>
                <option value="<?= $cliente['id_cliente'] ?>">
                    <?= htmlspecialchars($cliente['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Autoparte</label>
        <select name="id_pieza" id="pieza" required>
            <option value="">Selecciona una autoparte</option>
            <?php foreach ($piezas as $pieza): ?>
                <option
                    value="<?= $pieza['id_pieza'] ?>"
                    data-precio="<?= $pieza['precio_venta'] ?>"
                    data-stock="<?= $pieza['stock'] ?>">
                    <?= htmlspecialchars($pieza['codigo'] . ' - ' . $pieza['nombre']) ?>
                    | Stock: <?= $pieza['stock'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Cantidad</label>
        <input type="number" name="cantidad" id="cantidad" min="1" value="1" required>

        <label>Precio unitario</label>
        <input type="text" id="precio" readonly>

        <label>Total</label>
        <input type="text" id="total" readonly>

        <label>Método de pago</label>
        <select name="metodo_pago" required>
            <option value="efectivo">Efectivo</option>
            <option value="tarjeta">Tarjeta</option>
            <option value="transferencia">Transferencia</option>
        </select>

        <button type="submit">Registrar venta</button>
    </form>

    <p><a href="index.php">Volver a ventas</a></p>
</div>

<script>
const pieza = document.getElementById('pieza');
const cantidad = document.getElementById('cantidad');
const precio = document.getElementById('precio');
const total = document.getElementById('total');

function calcularTotal() {
    const opcion = pieza.options[pieza.selectedIndex];
    const valor = parseFloat(opcion.dataset.precio || 0);
    const stock = parseInt(opcion.dataset.stock || 0);
    const cantidadActual = parseInt(cantidad.value || 0);

    precio.value = '$' + valor.toFixed(2);
    total.value = '$' + (valor * cantidadActual).toFixed(2);

    cantidad.max = stock;

    if (cantidadActual > stock) {
        cantidad.setCustomValidity('La cantidad supera las existencias disponibles.');
    } else {
        cantidad.setCustomValidity('');
    }
}

pieza.addEventListener('change', calcularTotal);
cantidad.addEventListener('input', calcularTotal);
</script>

</body>
</html>
