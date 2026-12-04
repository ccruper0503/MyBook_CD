<?php
namespace controlador;

use modelo\LibroModel;

class BibliotecaController {
    private LibroModel $libroModel;

    public function __construct(LibroModel $libroModel) {
        $this->libroModel = $libroModel;
    }

    public function procesar(): array {
        $errores = [];
        $accion = $_GET['accion'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'anadir') {
            $errores = $this->agregarLibro();
        }

        return [
            'errores' => $errores
        ];
    }

    public function agregarLibro(): array {
        $errores = [];

        if (!isset($_SESSION['usuario_id'])) {
            $errores[] = 'Debes iniciar sesión para añadir libros.';
            return $errores;
        }

        $titulo = trim($_POST['titulo'] ?? '');

        if ($titulo === '') {
            $errores[] = 'El título es obligatorio.';
        } elseif (strlen($titulo) > 150) {
            $errores[] = 'El título no puede tener más de 150 caracteres.';
        } else {
            $this->libroModel->agregarLibro((int)$_SESSION['usuario_id'], $titulo);
            header('Location: index.php?accion=biblioteca');
            exit;
        }

        return $errores;
    }
}
