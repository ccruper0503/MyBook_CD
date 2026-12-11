<?php
namespace controlador;
use modelo\UsuarioModel;

class UsuarioController{
    private UsuarioModel $usuario;
    private string $error = '';

    public function __construct(UsuarioModel $usuario)
    {
        $this->usuario = $usuario;
    }

    public function getError() {
        return $this->error;
    }

    public function comprobarAcceso(string $accion){
        if ($accion == 'biblioteca' || $accion == 'añadir' || $accion == 'cambiar' || $accion == 'eliminar') {
            if (!isset($_SESSION['usuario_id'])) {
                header('Location: index.php?accion=login');
                exit;
            }
        }
    }

    public function procesarRegistro(){
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            return 'registroview';
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmacion = $_POST['confirmacion'] ?? '';

        if ($nombre == '' || $email == '' || $password == '' || $confirmacion == '') {
            $this->error = 'Todos los campos son obligatorios.';
        } elseif (mb_strlen($nombre) > 100) {
            $this->error = 'El nombre no puede tener más de 100 caracteres.';
        } elseif (mb_strlen($email) > 150) {
            $this->error = 'El correo no puede tener más de 150 caracteres.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error = 'Introduce un correo electrónico válido.';
        } elseif (mb_strlen($password) < 8) {
            $this->error = 'La contraseña debe tener al menos 8 caracteres.';
        } elseif ($password !== $confirmacion) {
            $this->error = 'Las contraseñas no coinciden.';
        } elseif ($this->usuario->obtenerEmailUsuario($email) != false) {
            $this->error = 'Ya existe una cuenta con ese correo.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $this->usuario->crearUsuario($nombre, $email, $hash);

            header('Location: index.php?accion=login');
            exit;
        }

        return 'registroview';
    }

    public function procesarLogin(){
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            return 'loginview';
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email == '' || $password == '') {
            $this->error = 'Introduce el correo y la contraseña.';
        } else {
            $usuarioEncontrado = $this->usuario->obtenerEmailUsuario($email);

            if ($usuarioEncontrado == false) {
                $this->error = 'Correo o contraseña incorrectos.';
            } 
            elseif (!password_verify($password, $usuarioEncontrado['password'])) {
                $this->error = 'Correo o contraseña incorrectos.';
            } 
            else {
                $_SESSION['usuario_id'] = $usuarioEncontrado['id'];
                $_SESSION['usuario_nombre'] = $usuarioEncontrado['nombre'];

                header('Location: index.php?accion=biblioteca');
                exit;
            }
        }

        return 'loginview';
    }

    public function procesarCerrarSesion(){
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?accion=login');
        exit;
    }
}
?>
