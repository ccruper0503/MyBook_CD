<?php
$dsn = 'mysql:dbname=mybook_clase;host=db;charset=utf8mb4';
$usuario = 'root';
$contrasena = 'root';

try {
    $pdo = new PDO($dsn, $usuario, $contrasena, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Error de conexión con la base de datos.');
}
