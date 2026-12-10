<?php
namespace controlador;

use modelo\LibroModel;

class BibliotecaController {
    private LibroModel $libroModel;
    private array $libros = [];
    private array $errores = [];

    public function __construct(LibroModel $libroModel) {
        $this->libroModel = $libroModel;
    }

    public function getLibros(): array {
        return $this->libros;
    }

    public function getErrores(): array {
        return $this->errores;
    }

    public function obtenerLibro(): string {
        $this->errores = [];
        $this->libros = [];

        if (!isset($_SESSION['usuario_id'])) {
            $this->errores[] = 'Debes iniciar sesión para ver tu biblioteca.';
            return 'bibliotecaview';
        }

        $this->libros = $this->libroModel->obtenerLibros((int)$_SESSION['usuario_id']);
        return 'bibliotecaview';
    }

    public function agregarLibro(): string {
        $this->errores = [];
        $this->libros = [];

        if (!isset($_SESSION['usuario_id'])) {
            $this->errores[] = 'Debes iniciar sesión para añadir libros.';
            return 'bibliotecaview';
        }

        $titulo = trim($_POST['titulo'] ?? '');

        if ($titulo === '') {
            $this->errores[] = 'El título es obligatorio.';
        } elseif (strlen($titulo) > 150) {
            $this->errores[] = 'El título no puede tener más de 150 caracteres.';
        } else {
            $this->libroModel->agregarLibro((int)$_SESSION['usuario_id'], $titulo);
            header('Location: index.php?accion=biblioteca');
            exit;
        }

        $this->libros = $this->libroModel->obtenerLibros((int)$_SESSION['usuario_id']);
        return 'bibliotecaview';
    }
}
