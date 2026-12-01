<?php
namespace controlador;
use modelo\UsuarioModel;

class BibliotecaController{
    private UsuarioModel $usuario;

    public function __construct(UsuarioModel $usuario)
    {
        $this->usuario = $usuario;
    }

    //ESTA ES LA PARTE DE LOS USUARIOS

    public function procesarRegistro(){
        /*En otro Scrum se realiza exactamente para el 8*/
    }

    public function procesarLogin(){
        /*En otro Scrum se realiza exactamente para el 9*/
    }

    public function procesarCerrarSesion(){
        /*Para eliminar la sesión activa
        En otro scrum se realiza exactamente para el 9
        */
    }
    
    //ESTA ES LA PARTE DE LA LIBRERIA
        public function obtenerLibro(){
        //scrum13
    }

    public function agregarLibro(){
        //scrum12
    }

    public function cambiarEstado(){
        //scrum14
    }

    public function eliminarLibro(){
        //scrum15
    }
}


?>