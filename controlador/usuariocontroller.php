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

    public function procesarRegistro(){
        
        $nombre = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmacion = $_POST['confirmacion'] ?? '';

        if ($nombre = '' || $email = '' || $password = '' || $confirmacion = '') {
            $this->error = 'Todos los campos son obligatorios.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error = 'Introduce un correo electrónico válido.';
        } elseif (strlen($password) < 8) {
            $this->error = 'La contraseña debe tener al menos 8 caracteres.';
        } elseif ($password !== $confirmacion) {
            $this->error = 'Las contraseñas no coinciden.';
        } 
        return 'registroview';
    }

    public function procesarLogin(){
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $resultado = $this->usuario->obtenerEmailUsuario($email);


        return 'loginview';
    }

    public function procesarCerrarSesion(){
        /*Para eliminar la sesión activa
        En otro scrum se realiza exactamente para el 9
        */
        return 'loginview';
    }
}