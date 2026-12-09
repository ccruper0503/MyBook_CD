<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../config.php';
require __DIR__ . '/../modelo/usuariomodel.php';
require __DIR__ . '/../modelo/libromodel.php';
require __DIR__ . '/../controlador/usuariocontroller.php';
require __DIR__ . '/../controlador/bibliotecacontroller.php';

use modelo\UsuarioModel;
use modelo\LibroModel;
use controlador\UsuarioController;
use controlador\BibliotecaController;

try {
    $pdo = new PDO(DNS, USUARIO, CONTRASEÑA, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    exit("❌ Error: No se ha podido conectar con la base de datos. Por favor intentelo más tarde");
}

$usuario = new UsuarioModel($pdo);
$libro = new LibroModel($pdo);
$controladoruser = new UsuarioController($usuario);
$controladorbiblio = new BibliotecaController($libro);

$botonRegistrar = isset($_POST['registrar']);
$botonEntrar = isset($_POST['entrar']);
$botonSalir = isset($_POST['salir']);
$botonAnadir = isset($_POST['anadir']);

$paginaRegistro = isset($_GET['registro']);
$paginaBiblioteca = isset($_GET['biblioteca']);

if ($botonRegistrar) {
    $controladoruser->redirigirSiHaySesion();
    $vista = $controladoruser->procesarRegistro();
} elseif ($botonEntrar) {
    $controladoruser->redirigirSiHaySesion();
    $vista = $controladoruser->procesarLogin();
} elseif ($botonSalir) {
    $vista = $controladoruser->procesarCerrarSesion();
} elseif ($botonAnadir) {
    $controladoruser->comprobarSesion();
    $vista = $controladorbiblio->agregarLibro();
    $libros = $controladorbiblio->getLibros();
    $errores = $controladorbiblio->getErrores();
} elseif ($paginaRegistro) {
    $controladoruser->redirigirSiHaySesion();
    $vista = $controladoruser->procesarRegistro();
} elseif ($paginaBiblioteca) {
    $controladoruser->comprobarSesion();
    $vista = $controladorbiblio->obtenerLibro();
    $libros = $controladorbiblio->getLibros();
    $errores = $controladorbiblio->getErrores();
} else {
    $controladoruser->redirigirSiHaySesion();
    $vista = $controladoruser->procesarLogin();
}

require __DIR__ . '/../vista/' . $vista . '.php';

?>
