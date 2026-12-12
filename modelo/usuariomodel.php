<?php
namespace modelo;
use PDO;

class UsuarioModel{
    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function obtenerEmailUsuario(string $email){
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->bindParam(":email", $email);
        $sentencia->setFetchMode(PDO::FETCH_ASSOC);
        $sentencia->execute();
        $usuario = $sentencia->fetch();
        return $usuario;
    }

    public function crearUsuario(string $nombre, string $email, string $password){
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)";
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->bindParam(":nombre", $nombre);
        $sentencia->bindParam(":email", $email);
        $sentencia->bindParam(":password", $hash);
        return $sentencia->execute();
    }

}

?>
