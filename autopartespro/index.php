
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: modules/auth/login.php');
    exit;
}

$usuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel principal | AutoPartes Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard">

    <header>
        <h1>AutoPartes Pro</h1>
        <p>Sistema de gestión de refaccionaria</p>
    </header>

    <section>
        <h2>Bienvenido, <?= htmlspecialchars($usuario['nombre']) ?></h2>
        <p>Rol: <?= htmlspecialchars($usuario['rol']) ?></p>
        <p>Selecciona el módulo al que deseas ingresar.</p>
    </section>

    <h2>Módulos del sistema</h2>

    <div class="dashboard-grid">

        <a href="modules/piezas/index.php" class="dashboard-card">
            <h3>Inventario</h3>
            <p>Administrar autopartes y existencias.</p>
        </a>

        <a href="modules/clientes/index.php" class="dashboard-card">
            <h3>Clientes</h3>
            <p>Registrar y administrar clientes.</p>
        </a>

        <a href="modules/proveedores/index.php" class="dashboard-card">
            <h3>Proveedores</h3>
            <p>Administrar proveedores.</p>
        </a>

        <a href="modules/ventas/index.php" class="dashboard-card">
            <h3>Ventas</h3>
            <p>Registrar y consultar ventas.</p>
        </a>

        <a href="modules/compras/index.php" class="dashboard-card">
            <h3>Compras</h3>
            <p>Registrar compras y entradas de inventario.</p>
        </a>

        <a href="modules/reportes/index.php" class="dashboard-card">
            <h3>Reportes</h3>
            <p>Consultar indicadores del negocio.</p>
        </a>

    </div>

    <footer>
        <a href="modules/auth/logout.php">Cerrar sesión</a>
    </footer>

</div>

</body>
</html>
