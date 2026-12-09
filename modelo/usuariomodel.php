<?php
namespace modelo;
use PDO;

class UsuarioModel{
    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    // Busca un usuario por su correo.
    // Devuelve un array con sus datos (id, nombre, email, password)
    // o false si no existe ningún usuario con ese correo.
    public function obtenerEmailUsuario(string $email){
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->bindParam(":email", $email);
        $sentencia->setFetchMode(PDO::FETCH_ASSOC);
        $sentencia->execute();
        // fetch() devuelve una sola fila (el email es UNIQUE, solo puede haber uno)
        $usuario = $sentencia->fetch();
        return $usuario;
    }

    // Inserta un usuario nuevo.
    // $password debe llegar ya convertida en hash con password_hash().
    public function crearUsuario(string $nombre, string $email, string $password){
        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)";
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->bindParam(":nombre", $nombre);
        $sentencia->bindParam(":email", $email);
        $sentencia->bindParam(":password", $password);
        return $sentencia->execute();
    }

}

?>
