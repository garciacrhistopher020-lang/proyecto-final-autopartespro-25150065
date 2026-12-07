
<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
    exit;
}

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="login-body">

<div class="login-container">
    <h1>AutoPartes Pro</h1>
    <p>Sistema de gestión de refaccionaria</p>

    <?php if ($error): ?>
        <div class="error-message">Usuario o contraseña incorrectos</div>
    <?php endif; ?>

    <form action="authenticate.php" method="POST">
        <label>Usuario</label>
        <input type="text" name="usuario" required autofocus>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit">Iniciar sesión</button>
    </form>
</div>

</body>
</html>
