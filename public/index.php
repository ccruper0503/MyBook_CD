<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../config.php';
require __DIR__ . '/../modelo/usuariomodel.php';
require __DIR__ . '/../modelo/libromodel.php';
require __DIR__ . '/../controlador/bibliotecacontroller.php';

use modelo\UsuarioModel;
use modelo\LibroModel;
use controlador\BibliotecaController;

try {
    $pdo = new PDO(DNS, USUARIO, CONTRASEÑA, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    exit("❌ Error: No se ha podido conectar con la base de datos. Por favor intentelo más tarde");
}

$usuario = new UsuarioModel($pdo);
$libroModel = new LibroModel($pdo);
$controlador = new BibliotecaController($libroModel);

$accion = $_GET['accion'] ?? $_POST['accion'] ?? 'login';

switch ($accion) {
    case 'registro':
        $vista = $controlador->procesarRegistro();
        break;
    case 'logout':
        $vista = $controlador->procesarCerrarSesion();
        break;
    case 'biblioteca':
        $vista = $controlador->obtenerLibro();
        $libros = $controlador->getLibros();
        $errores = $controlador->getErrores();
        break;
    case 'anadir':
        $vista = $controlador->agregarLibro();
        $libros = $controlador->getLibros();
        $errores = $controlador->getErrores();
        break;
    case 'cambiar':
        $vista = $controlador->cambiarEstado();
        break;
    case 'eliminar':
        $vista = $controlador->eliminarLibro();
        break;
    default:
        $vista = $controlador->procesarLogin();
}
require __DIR__ . '/../vista/' . $vista . '.php';

?>
