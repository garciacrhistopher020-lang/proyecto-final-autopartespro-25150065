
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

$sql = "SELECT u.id_usuario, u.nombre, u.usuario, u.password, u.id_rol, r.nombre AS rol
        FROM usuarios u
        INNER JOIN roles r ON u.id_rol = r.id_rol
        WHERE u.usuario = :usuario AND u.activo = 1
        LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->execute(['usuario' => $usuario]);
$datos = $stmt->fetch();

if ($datos && password_verify($password, $datos['password'])) {
    session_regenerate_id(true);

    $_SESSION['usuario'] = [
        'id' => $datos['id_usuario'],
        'nombre' => $datos['nombre'],
        'usuario' => $datos['usuario'],
        'rol' => $datos['rol'],
        'id_rol' => $datos['id_rol']
    ];

    header('Location: ../../index.php');
    exit;
}

header('Location: login.php?error=1');
exit;
