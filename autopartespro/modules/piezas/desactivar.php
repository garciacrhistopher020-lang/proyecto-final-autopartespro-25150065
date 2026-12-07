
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conexion->prepare("UPDATE piezas SET activo = 0 WHERE id_pieza = ?");
    $stmt->execute([$id]);

    header('Location: index.php');
    exit;
}

$stmt = $conexion->prepare("SELECT nombre FROM piezas WHERE id_pieza = ? AND activo = 1");
$stmt->execute([$id]);
$pieza = $stmt->fetch();

if (!$pieza) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Desactivar autoparte</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .confirmacion {
            max-width: 500px;
            margin: 100px auto;
            padding: 30px;
            background: #1e293b;
            border-radius: 12px;
            text-align: center;
        }

        .confirmacion button {
            padding: 12px 20px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .confirmacion a {
            color: #fb923c;
            margin-left: 15px;
        }
    </style>
</head>
<body>

<div class="confirmacion">
    <h1>Desactivar autoparte</h1>

    <p>¿Estás seguro de que deseas desactivar:</p>

    <h3><?= htmlspecialchars($pieza['nombre']) ?></h3>

    <form method="POST">
        <button type="submit">Sí, desactivar</button>
        <a href="index.php">Cancelar</a>
    </form>
</div>

</body>
</html>
