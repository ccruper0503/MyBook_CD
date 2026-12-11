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

$accionGet = $_GET['accion'] ?? '';
$accionPost = $_POST['accion'] ?? '';

if ($accionGet != '') {
    $accion = $accionGet;
} elseif ($accionPost != '') {
    $accion = $accionPost;
} else {
    $accion = 'login';
}

$controladoruser->comprobarAcceso($accion);

if ($accion == 'registro') {
    $vista = $controladoruser->procesarRegistro();
} elseif ($accion == 'login') {
    $vista = $controladoruser->procesarLogin();
} elseif ($accion == 'logout') {
    $vista = $controladoruser->procesarCerrarSesion();
} elseif ($accion == 'biblioteca') {
    $vista = $controladorbiblio->obtenerLibro();
    $libros = $controladorbiblio->getLibros();
    $errores = $controladorbiblio->getErrores();
    $estadisticas = $controladorbiblio->getEstadisticas();
} elseif ($accion == 'añadir') {
    $vista = $controladorbiblio->agregarLibro();
    $libros = $controladorbiblio->getLibros();
    $errores = $controladorbiblio->getErrores();
    $estadisticas = $controladorbiblio->getEstadisticas();
} elseif ($accion == 'cambiar') {
    $vista = $controladorbiblio->cambiarEstado();
    $libros = $controladorbiblio->getLibros();
    $errores = $controladorbiblio->getErrores();
    $estadisticas = $controladorbiblio->getEstadisticas();
} elseif ($accion == 'eliminar') {
    $vista = $controladorbiblio->eliminarLibro();
    $libros = $controladorbiblio->getLibros();
    $errores = $controladorbiblio->getErrores();
    $estadisticas = $controladorbiblio->getEstadisticas();
} else {
    $vista = $controladoruser->procesarLogin();
}
require __DIR__ . '/../vista/' . $vista . '.php';

?>