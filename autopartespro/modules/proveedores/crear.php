
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if ($nombre === '') {
        $error = 'El nombre del proveedor es obligatorio.';
    } else {
        $sql = "INSERT INTO proveedores (nombre, telefono, correo, direccion)
                VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$nombre, $telefono, $correo, $direccion]);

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
    <title>Registrar proveedor | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="login-container">
    <h1>Registrar proveedor</h1>

    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Nombre del proveedor</label>
        <input type="text" name="nombre" required>

        <label>Teléfono</label>
        <input type="text" name="telefono">

        <label>Correo electrónico</label>
        <input type="email" name="correo">

        <label>Dirección</label>
        <input type="text" name="direccion">

        <button type="submit">Guardar proveedor</button>
    </form>

    <p><a href="index.php">Volver a proveedores</a></p>
</div>

</body>
</html>
