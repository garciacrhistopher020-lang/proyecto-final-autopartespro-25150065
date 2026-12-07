
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conexion->prepare("SELECT * FROM piezas WHERE id_pieza = ?");
$stmt->execute([$id]);
$pieza = $stmt->fetch();

if (!$pieza) {
    die('Autoparte no encontrada.');
}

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
            $sql = "UPDATE piezas SET
                    id_categoria = ?,
                    id_marca = ?,
                    codigo = ?,
                    nombre = ?,
                    descripcion = ?,
                    precio_compra = ?,
                    precio_venta = ?,
                    stock = ?,
                    stock_minimo = ?
                    WHERE id_pieza = ?";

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
                $stock_minimo,
                $id
            ]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'No se pudo actualizar. Verifica que el código no esté repetido.';
        }
    }

    $pieza = array_merge($pieza, $_POST);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar autoparte</title>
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
    <h1>Editar autoparte</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Código</label>
        <input type="text" name="codigo" value="<?= htmlspecialchars($pieza['codigo']) ?>" required>

        <label>Nombre</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($pieza['nombre']) ?>" required>

        <label>Categoría</label>
        <select name="id_categoria" required>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= $categoria['id_categoria'] ?>" <?= $pieza['id_categoria'] == $categoria['id_categoria'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($categoria['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Marca</label>
        <select name="id_marca" required>
            <?php foreach ($marcas as $marca): ?>
                <option value="<?= $marca['id_marca'] ?>" <?= $pieza['id_marca'] == $marca['id_marca'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($marca['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Descripción</label>
        <textarea name="descripcion"><?= htmlspecialchars($pieza['descripcion'] ?? '') ?></textarea>

        <label>Precio de compra</label>
        <input type="number" name="precio_compra" min="0" step="0.01" value="<?= htmlspecialchars($pieza['precio_compra']) ?>" required>

        <label>Precio de venta</label>
        <input type="number" name="precio_venta" min="0" step="0.01" value="<?= htmlspecialchars($pieza['precio_venta']) ?>" required>

        <label>Existencias</label>
        <input type="number" name="stock" min="0" value="<?= htmlspecialchars($pieza['stock']) ?>" required>

        <label>Stock mínimo</label>
        <input type="number" name="stock_minimo" min="0" value="<?= htmlspecialchars($pieza['stock_minimo']) ?>" required>

        <button type="submit">Guardar cambios</button>
    </form>
</div>

</body>
</html>
