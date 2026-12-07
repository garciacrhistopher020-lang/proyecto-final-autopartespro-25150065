
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$proveedores = $conexion->query(
    "SELECT id_proveedor, nombre FROM proveedores
     WHERE activo = 1 ORDER BY nombre"
)->fetchAll();

$piezas = $conexion->query(
    "SELECT id_pieza, codigo, nombre, precio_compra, stock
     FROM piezas
     WHERE activo = 1
     ORDER BY nombre"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar compra | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-container" style="max-width:600px;">
    <h1>Registrar compra</h1>

    <form method="POST" action="guardar.php">

        <label>Proveedor</label>
        <select name="id_proveedor" required>
            <option value="">Selecciona un proveedor</option>
            <?php foreach ($proveedores as $proveedor): ?>
                <option value="<?= $proveedor['id_proveedor'] ?>">
                    <?= htmlspecialchars($proveedor['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Autoparte</label>
        <select name="id_pieza" id="pieza" required>
            <option value="">Selecciona una autoparte</option>
            <?php foreach ($piezas as $pieza): ?>
                <option
                    value="<?= $pieza['id_pieza'] ?>"
                    data-precio="<?= $pieza['precio_compra'] ?>">
                    <?= htmlspecialchars($pieza['codigo'] . ' - ' . $pieza['nombre']) ?>
                    | Stock actual: <?= $pieza['stock'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Cantidad</label>
        <input type="number" name="cantidad" id="cantidad" min="1" value="1" required>

        <label>Precio de compra unitario</label>
        <input type="number" name="precio_unitario" id="precio" min="0.01" step="0.01" required>

        <label>Total de la compra</label>
        <input type="text" id="total" readonly>

        <button type="submit">Registrar compra</button>
    </form>

    <p><a href="index.php">Volver a compras</a></p>
</div>

<script>
const pieza = document.getElementById('pieza');
const cantidad = document.getElementById('cantidad');
const precio = document.getElementById('precio');
const total = document.getElementById('total');

function calcularTotal() {
    const opcion = pieza.options[pieza.selectedIndex];
    const precioActual = parseFloat(opcion.dataset.precio || 0);
    const cantidadActual = parseInt(cantidad.value || 0);

    if (pieza.value && !precio.dataset.modificado) {
        precio.value = precioActual.toFixed(2);
    }

    total.value = '$' + (
        parseFloat(precio.value || 0) * cantidadActual
    ).toFixed(2);
}

precio.addEventListener('input', () => {
    precio.dataset.modificado = '1';
    calcularTotal();
});

pieza.addEventListener('change', () => {
    precio.dataset.modificado = '';
    calcularTotal();
});

cantidad.addEventListener('input', calcularTotal);
</script>

</body>
</html>
