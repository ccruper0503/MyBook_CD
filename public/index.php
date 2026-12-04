<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../config.php';
require __DIR__ . '/../modelo/usuariomodel.php';
require __DIR__ . '/../modelo/libromodel.php';
require __DIR__ . '/../controlador/usuariocontroller.php';
require __DIR__ . '/../controlador/bibliotecacontroller.php';

use modelo\UsuarioModel;
use controlador\BibliotecaController;
use controlador\UsuarioController;
use modelo\LibroModel;

try {
    $pdo = new PDO(DNS, USUARIO, CONTRASEÑA, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    exit("❌ Error: No se ha podido conectar con la base de datos. Por favor intentelo más tarde");
}

$usuario = new UsuarioModel($pdo);
$libro = new LibroModel($pdo);
$controladorbiblio = new BibliotecaController($libro);
$controladoruser = new UsuarioController($usuario);

$accion = $_POST['accion'] ?? 'login';

switch ($accion) {
    case 'registro':
        $vista = $controladoruser->procesarRegistro();
        break;
    case 'logout':
        $vista = $controladoruser->procesarCerrarSesion();
        break;
    case 'biblioteca':
        $vista = $controladorbiblio->procesar();
        break;
    case 'anadir':
        $vista = $controladorbiblio->agregarLibro();
        break;
    /*case 'cambiar':
        $vista = $controladorbiblio->cambiarEstado();
        break;
    case 'eliminar':
        $vista = $controladorbiblio->eliminarLibro();
        break;*/
    default:
        $vista = $controladoruser->procesarLogin();
}
require __DIR__ . '/../vista/' . $vista . '.php';

?>
