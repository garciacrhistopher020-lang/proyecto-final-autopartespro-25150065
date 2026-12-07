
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

$stmt = $conexion->prepare("SELECT * FROM proveedores WHERE id_proveedor = ? AND activo = 1");
$stmt->execute([$id]);
$proveedor = $stmt->fetch();

if (!$proveedor) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if ($nombre === '') {
        $error = 'El nombre del proveedor es obligatorio.';
    } else {
        $sql = "UPDATE proveedores
                SET nombre = ?, telefono = ?, correo = ?, direccion = ?
                WHERE id_proveedor = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$nombre, $telefono, $correo, $direccion, $id]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar proveedor | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-container">
    <h1>Editar proveedor</h1>

    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Nombre del proveedor</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($proveedor['nombre']) ?>" required>

        <label>Teléfono</label>
        <input type="text" name="telefono" value="<?= htmlspecialchars($proveedor['telefono'] ?? '') ?>">

        <label>Correo electrónico</label>
        <input type="email" name="correo" value="<?= htmlspecialchars($proveedor['correo'] ?? '') ?>">

        <label>Dirección</label>
        <input type="text" name="direccion" value="<?= htmlspecialchars($proveedor['direccion'] ?? '') ?>">

        <button type="submit">Guardar cambios</button>
    </form>

    <p><a href="index.php">Volver a proveedores</a></p>
</div>

</body>
</html>
