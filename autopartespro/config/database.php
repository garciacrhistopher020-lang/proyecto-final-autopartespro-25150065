
<?php

$host = '127.0.0.1';
$port = '3306';
$dbname = 'autopartes_pro';
$username = 'autopartes_app';
$password = 'AutoPartes_2026_Segura!';

try {
    $conexion = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión con la base de datos.");
}
