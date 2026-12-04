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
        return 'registroview';
    }

    public function procesarLogin(){
        /*En otro Scrum se realiza exactamente para el 9*/
        return 'loginview';
    }

    public function procesarCerrarSesion(){
        /*Para eliminar la sesión activa
        En otro scrum se realiza exactamente para el 9
        */
        return 'loginview';
    }

    //ESTA ES LA PARTE DE LA LIBRERIA
        public function obtenerLibro(){
        //scrum13
        return 'bibliotecaview';
    }

    public function agregarLibro(){
        //scrum12
        return 'bibliotecaview';
    }

    public function cambiarEstado(){
        //scrum14
        return 'bibliotecaview';
    }

    public function eliminarLibro(){
        //scrum15
        return 'bibliotecaview';
    }
}


?>
