<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../config.php';
require __DIR__ . '/../modelo/usuariomodel.php';
require __DIR__ . '/../controlador/bibliotecacontroller.php';

use modelo\UsuarioModel;
use controlador\BibliotecaController;

try {
    $pdo = new PDO(DNS, USUARIO, CONTRASEÑA, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $usuario = new UsuarioModel($pdo);
    $controlador = new BibliotecaController($usuario);
    $controlador->procesar();


} catch (PDOException $e) {
    exit("❌ Error: No se ha podido conectar con la base de datos. Por favor intentelo más tarde"); 
}

require __DIR__ . '/../vista/bibliotecaview.php';
require __DIR__ . '/../vista/loginview.php';
require __DIR__ . '/../vista/registroview.php';

?>