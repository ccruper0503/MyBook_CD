<?php
namespace controlador;
use modelo\UsuarioModel;

class BibliotecaController{
    private UsuarioModel $usuario;

    public function __construct(UsuarioModel $usuario)
    {
        $this->usuario = $usuario;
    }
    public function procesar(){
        /*Este es el contenido para procesar toda la información aquí hay que escribir.*/ 
    }
}


?>