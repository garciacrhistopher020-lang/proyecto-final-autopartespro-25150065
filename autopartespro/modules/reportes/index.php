
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

$tipo = $_GET['tipo'] ?? '';
$fechaInicio = $_GET['fecha_inicio'] ?? date('Y-01-01');
$fechaFin = $_GET['fecha_fin'] ?? date('Y-m-d');
$limite = max(1, min(100, (int)($_GET['limite'] ?? 5)));
$anio = (int)($_GET['anio'] ?? date('Y'));

$titulos = [
    'ventas_periodo' => 'Ventas por período',
    'top_autopartes' => 'Autopartes más vendidas',
    'stock_bajo' => 'Inventario con stock bajo',
    'ventas_categoria' => 'Ventas por categoría',
    'clientes_top' => 'Clientes principales',
    'ventas_usuario' => 'Ventas por vendedor',
    'sin_ventas' => 'Autopartes sin ventas',
    'clientes_sin_compras' => 'Clientes sin compras',
    'ventas_mensuales' => 'Comparativa mensual',
    'resumen' => 'Resumen general'
];

$resultados = [];
$error = '';

try {
    if ($tipo !== '') {
        switch ($tipo) {
            case 'ventas_periodo':
                if ($fechaInicio > $fechaFin) {
                    throw new Exception('La fecha inicial no puede ser posterior a la fecha final.');
                }
                $stmt = $conexion->prepare("CALL sp_reporte_ventas_periodo(?, ?)");
                $stmt->execute([$fechaInicio, $fechaFin]);
                break;

            case 'top_autopartes':
                $stmt = $conexion->prepare("CALL sp_reporte_top_autopartes(?)");
                $stmt->execute([$limite]);
                break;

            case 'stock_bajo':
                $stmt = $conexion->query("CALL sp_reporte_stock_bajo()");
                break;

            case 'ventas_categoria':
                $stmt = $conexion->query("CALL sp_reporte_ventas_categoria()");
                break;

            case 'clientes_top':
                $stmt = $conexion->prepare("CALL sp_reporte_clientes_top(?)");
                $stmt->execute([$limite]);
                break;

            case 'ventas_usuario':
                $stmt = $conexion->query("CALL sp_reporte_ventas_usuario()");
                break;

            case 'sin_ventas':
                $stmt = $conexion->query("CALL sp_reporte_autopartes_sin_ventas()");
                break;

            case 'clientes_sin_compras':
                $stmt = $conexion->query("CALL sp_reporte_clientes_sin_compras()");
                break;

            case 'ventas_mensuales':
                if ($anio < 2000 || $anio > 2100) {
                    throw new Exception('Selecciona un año válido.');
                }
                $stmt = $conexion->prepare("CALL sp_reporte_ventas_mensuales(?)");
                $stmt->execute([$anio]);
                break;

            case 'resumen':
                $stmt = $conexion->query("CALL sp_reporte_resumen_general()");
                break;

            default:
                throw new Exception('Selecciona un reporte válido.');
        }

        $resultados = $stmt->fetchAll();
        $stmt->closeCursor();
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes | AutoPartes Pro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="dashboard">

    <h1>Reportes de AutoPartes Pro</h1>
    <p>Consulta la información y los indicadores del negocio.</p>

    <form method="GET" action="index.php">

        <label>Selecciona el reporte:</label>

        <select name="tipo" required>
            <option value="">Seleccionar reporte</option>
            <?php foreach ($titulos as $valor => $titulo): ?>
                <option value="<?= htmlspecialchars($valor) ?>"
                    <?= $tipo === $valor ? 'selected' : '' ?>>
                    <?= htmlspecialchars($titulo) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <p>
            <label>Fecha inicial:</label>
            <input type="date" name="fecha_inicio"
                   value="<?= htmlspecialchars($fechaInicio) ?>">
        </p>

        <p>
            <label>Fecha final:</label>
            <input type="date" name="fecha_fin"
                   value="<?= htmlspecialchars($fechaFin) ?>">
        </p>

        <p>
            <label>Límite de resultados:</label>
            <input type="number" name="limite"
                   min="1" max="100"
                   value="<?= $limite ?>">
        </p>

        <p>
            <label>Año de consulta:</label>
            <input type="number" name="anio"
                   min="2000" max="2100"
                   value="<?= $anio ?>">
        </p>

        <button type="submit">Consultar reporte</button>

    </form>

    <?php if ($error): ?>
        <p style="color:#f87171;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if ($tipo !== '' && !$error): ?>

        <h2><?= htmlspecialchars($titulos[$tipo]) ?></h2>

        <?php if (count($resultados) > 0): ?>

            <table>
                <thead>
                    <tr>
                        <?php foreach (array_keys($resultados[0]) as $columna): ?>
                            <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $columna))) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($resultados as $fila): ?>
                        <tr>
                            <?php foreach ($fila as $valor): ?>
                                <td>
                                    <?= htmlspecialchars((string)($valor ?? '')) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <p>No se encontraron resultados para este reporte.</p>

        <?php endif; ?>

    <?php endif; ?>

    <br>
    <a href="../../index.php">Volver al inicio</a>

</div>

</body>
</html>
