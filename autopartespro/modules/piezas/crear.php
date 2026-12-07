
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$categorias = $conexion->query("SELECT * FROM categorias WHERE activo = 1")->fetchAll();
$marcas = $conexion->query("SELECT * FROM marcas WHERE activo = 1")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = trim($_POST['codigo']);
    $nombre = trim($_POST['nombre']);
    $id_categoria = (int) $_POST['id_categoria'];
    $id_marca = (int) $_POST['id_marca'];
    $descripcion = trim($_POST['descripcion']);
    $precio_compra = (float) $_POST['precio_compra'];
    $precio_venta = (float) $_POST['precio_venta'];
    $stock = (int) $_POST['stock'];
    $stock_minimo = (int) $_POST['stock_minimo'];

    if ($codigo === '' || $nombre === '' || $precio_compra < 0 || $precio_venta < 0 || $stock < 0 || $stock_minimo < 0) {
        $error = 'Verifica los datos ingresados.';
    } else {
        try {
            $sql = "INSERT INTO piezas
            (id_categoria, id_marca, codigo, nombre, descripcion, precio_compra, precio_venta, stock, stock_minimo)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                $id_categoria,
                $id_marca,
                $codigo,
                $nombre,
                $descripcion,
                $precio_compra,
                $precio_venta,
                $stock,
                $stock_minimo
            ]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo registrar. Verifica que el código no esté repetido.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar autoparte</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .formulario { max-width: 650px; margin: 35px auto; padding: 25px; background: #1e293b; border-radius: 12px; }
        .formulario input, .formulario select, .formulario textarea { width: 100%; padding: 11px; margin: 8px 0 17px; background: #0f172a; color: white; border: 1px solid #475569; border-radius: 6px; }
        .formulario button { width: 100%; padding: 13px; background: #f97316; color: white; border: 0; border-radius: 6px; cursor: pointer; }
        .error { color: #fca5a5; margin-bottom: 15px; }
        .formulario a { color: #fb923c; }
    </style>
</head>
<body>

<div class="formulario">
    <a href="index.php">← Volver al inventario</a>
    <h1>Registrar autoparte</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Código</label>
        <input type="text" name="codigo" required>

        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Categoría</label>
        <select name="id_categoria" required>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= $categoria['id_categoria'] ?>">
                    <?= htmlspecialchars($categoria['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Marca</label>
        <select name="id_marca" required>
            <?php foreach ($marcas as $marca): ?>
                <option value="<?= $marca['id_marca'] ?>">
                    <?= htmlspecialchars($marca['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Descripción</label>
        <textarea name="descripcion"></textarea>

        <label>Precio de compra</label>
        <input type="number" name="precio_compra" min="0" step="0.01" required>

        <label>Precio de venta</label>
        <input type="number" name="precio_venta" min="0" step="0.01" required>

        <label>Existencias</label>
        <input type="number" name="stock" min="0" required>

        <label>Stock mínimo</label>
        <input type="number" name="stock_minimo" min="0" value="5" required>

        <button type="submit">Guardar autoparte</button>
    </form>
</div>

</body>
</html>
