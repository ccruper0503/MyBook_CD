<?php
namespace modelo;
use PDO;

class UsuarioModel{
    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function obtenerEmailUsuario(){

    }

}

?>