
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);
    $direccion = trim($_POST['direccion']);

    if ($nombre === '') {
        $error = 'El nombre del cliente es obligatorio.';
    } elseif ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido.';
    } else {
        $sql = "INSERT INTO clientes (nombre, telefono, correo, direccion)
                VALUES (?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            $nombre,
            $telefono,
            $correo !== '' ? $correo : null,
            $direccion
        ]);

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
    <title>Registrar cliente</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .formulario { max-width: 600px; margin: 40px auto; padding: 30px; background: #1e293b; border-radius: 12px; }
        .formulario input, .formulario textarea { width: 100%; padding: 12px; margin: 8px 0 18px; background: #0f172a; color: white; border: 1px solid #475569; border-radius: 6px; }
        .formulario button { width: 100%; padding: 13px; background: #f97316; color: white; border: none; border-radius: 6px; cursor: pointer; }
        .formulario a { color: #fb923c; }
        .error { color: #fca5a5; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="formulario">
    <a href="index.php">← Volver a clientes</a>

    <h1>Registrar cliente</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nombre completo</label>
        <input type="text" name="nombre" required>

        <label>Teléfono</label>
        <input type="text" name="telefono">

        <label>Correo electrónico</label>
        <input type="email" name="correo">

        <label>Dirección</label>
        <textarea name="direccion"></textarea>

        <button type="submit">Guardar cliente</button>
    </form>
</div>

</body>
</html>
