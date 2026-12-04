<?php
namespace modelo;
use PDO;

class LibroModel{
    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function obtenerLibros(int $usuarioId){
        $sql = 'SELECT * FROM libros WHERE usuario_id = :usuario_id';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->bindParam(':usuario_id', $usuarioId);
        $sentencia->setFetchMode(PDO::FETCH_ASSOC);
        $sentencia->execute();
        $libros = $sentencia->fetchAll();

        return $libros;
    }

    public function agregarLibro(int $usuarioId, string $titulo){
        $sql = 'INSERT INTO libros (usuario_id, titulo) VALUES (:usuario_id, :titulo)';
    
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->bindParam(':titulo', $titulo);
        $sentencia->bindParam(':usuario_id', $usuarioId);
        return $sentencia->execute();
    }
    public function cambiarEstado(int $id, int $usuarioId, int $leido){
        $sql = 'UPDATE libros SET leido = :leido WHERE id = :id AND usuario_id = :usuario_id';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->bindParam(':leido', $leido);
        $sentencia->bindParam(':id', $id);
        $sentencia->bindParam(':usuario_id', $usuarioId);
        return $sentencia->execute();
    }

    public function eliminarLibro(int $id, int $usuarioId){
        $sql = 'DELETE FROM libros WHERE id = :id AND usuario_id = :usuario_id';

        $sentencia = $this->pdo->prepare($sql);
        $sentencia->bindParam(':id', $id);
        $sentencia->bindParam(':usuario_id', $usuarioId);
        return $sentencia->execute();
    }

}
