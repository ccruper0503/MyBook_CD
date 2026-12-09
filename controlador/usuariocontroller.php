<?php
namespace controlador;
use modelo\UsuarioModel;

class UsuarioController{
    private UsuarioModel $usuario;
    private string $error = '';
    private string $mensaje = '';
    private string $nombre = '';
    private string $email = '';

    public function __construct(UsuarioModel $usuario)
    {
        $this->usuario = $usuario;
    }
    public function getError() {
        return $this->error;
    }
    public function getMensaje() {
        return $this->mensaje;
    }
    public function getNombre() {
        return $this->nombre;
    }
    public function getEmail() {
        return $this->email;
    }

    public function comprobarSesion(){
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    public function redirigirSiHaySesion(){
        if (isset($_SESSION['usuario_id'])) {
            header('Location: index.php?biblioteca');
            exit;
        }
    }

    public function procesarRegistro(){
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            return 'registroview';
        }

        $this->nombre = trim($_POST['nombre'] ?? '');
        $this->email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmacion = $_POST['confirmacion'] ?? '';

        if ($this->nombre == '' || $this->email == '' || $password == '' || $confirmacion == '') {
            $this->error = 'Todos los campos son obligatorios.';
        } elseif (strlen($this->nombre) > 100) {
            $this->error = 'El nombre no puede tener más de 100 caracteres.';
        } elseif (strlen($this->email) > 150) {
            $this->error = 'El correo no puede tener más de 150 caracteres.';
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->error = 'Introduce un correo electrónico válido.';
        } elseif (strlen($password) < 8) {
            $this->error = 'La contraseña debe tener al menos 8 caracteres.';
        } elseif ($password !== $confirmacion) {
            $this->error = 'Las contraseñas no coinciden.';
        } elseif ($this->usuario->obtenerEmailUsuario($this->email) != false) {
            $this->error = 'Ya existe una cuenta con ese correo.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $this->usuario->crearUsuario($this->nombre, $this->email, $hash);

            header('Location: index.php?registrado');
            exit;
        }

        return 'registroview';
    }

    public function procesarLogin(){
        if (isset($_GET['registrado'])) {
            $this->mensaje = 'Cuenta creada correctamente. Ya puedes iniciar sesión.';
        }

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            return 'loginview';
        }

        $this->email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($this->email == '' || $password == '') {
            $this->error = 'Introduce el correo y la contraseña.';
        } else {
            $usuarioEncontrado = $this->usuario->obtenerEmailUsuario($this->email);

            if ($usuarioEncontrado == false) {
                $this->error = 'Correo o contraseña incorrectos.';
            } elseif (!password_verify($password, $usuarioEncontrado['password'])) {
                $this->error = 'Correo o contraseña incorrectos.';
            } else {
                $_SESSION['usuario_id'] = $usuarioEncontrado['id'];
                $_SESSION['usuario_nombre'] = $usuarioEncontrado['nombre'];

                header('Location: index.php?biblioteca');
                exit;
            }
        }

        return 'loginview';
    }

    public function procesarCerrarSesion(){
        $_SESSION = [];
        session_destroy();

        header('Location: index.php');
        exit;
    }
}
?>
