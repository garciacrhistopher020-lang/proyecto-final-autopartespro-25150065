
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$sql = "SELECT * FROM clientes WHERE activo = 1 ORDER BY nombre";
$clientes = $conexion->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .contenido { max-width: 1200px; margin: 40px auto; padding: 20px; }
        .tabla { width: 100%; border-collapse: collapse; background: #1e293b; margin-top: 20px; }
        .tabla th, .tabla td { padding: 13px; border-bottom: 1px solid #334155; text-align: left; }
        .tabla th { color: #f97316; }
        .tabla tr:hover { background: #334155; }
        .boton { display: inline-block; background: #f97316; color: white; padding: 10px 16px; border-radius: 6px; text-decoration: none; }
        .volver { color: #f97316; text-decoration: none; }
        .tabla-contenedor { overflow-x: auto; }
    </style>
</head>
<body>

<div class="contenido">
    <a class="volver" href="../../index.php">← Volver al panel</a>

    <h1>Gestión de clientes</h1>
    <p>Consulta y administración de clientes registrados</p>

    <a class="boton" href="crear.php">+ Registrar cliente</a>

    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Dirección</th>
                    <th>Fecha de registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td><?= htmlspecialchars($cliente['nombre']) ?></td>
                    <td><?= htmlspecialchars($cliente['telefono'] ?? '') ?></td>
                    <td><?= htmlspecialchars($cliente['correo'] ?? '') ?></td>
                    <td><?= htmlspecialchars($cliente['direccion'] ?? '') ?></td>
                    <td><?= htmlspecialchars($cliente['fecha_registro']) ?></td>
                  <td>
    <a href="editar.php?id=<?= $cliente['id_cliente'] ?>" style="color:#fb923c;">
        Editar
    </a>

    <a href="desactivar.php?id=<?= $cliente['id_cliente'] ?>" style="color:#f87171; margin-left:10px;">
        Desactivar
    </a>
</td>
                </tr>
                <?php endforeach; ?>

                <?php if (count($clientes) === 0): ?>
                <tr>
                    <td colspan="6">No hay clientes registrados.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p>Total de clientes: <?= count($clientes) ?></p>
</div>

</body>
</html>
