<?php
namespace controlador;

use modelo\LibroModel;

class BibliotecaController {
    private LibroModel $libroModel;
    private array $libros = [];
    private array $errores = [];
    private array $estadisticas = [
        'total' => 0,
        'leidos' => 0,
        'pendientes' => 0,
        'porcentaje' => 0
    ];

    public function __construct(LibroModel $libroModel) {
        $this->libroModel = $libroModel;
    }

    public function getLibros(): array {
        return $this->libros;
    }

    public function getErrores(): array {
        return $this->errores;
    }

    public function getEstadisticas(): array {
        return $this->estadisticas;
    }

    private function calcularEstadisticas(): void {
        $total = count($this->libros);
        $leidos = 0;

        foreach ($this->libros as $libro) {
            if ($libro['leido']) {
                $leidos++;
            }
        }

        $pendientes = $total - $leidos;
        $porcentaje = $total > 0 ? round(($leidos / $total) * 100) : 0;

        $this->estadisticas = [
            'total' => $total,
            'leidos' => $leidos,
            'pendientes' => $pendientes,
            'porcentaje' => $porcentaje
        ];
    }

    private function cargarLibros(): void {
        $this->libros = $this->libroModel->obtenerLibros((int)$_SESSION['usuario_id']);
        $this->calcularEstadisticas();
    }

    public function obtenerLibro(): string {
        $this->errores = [];
        $this->libros = [];

        if (!isset($_SESSION['usuario_id'])) {
            $this->errores[] = 'Debes iniciar sesión para ver tu biblioteca.';
            return 'bibliotecaview';
        }

        $this->cargarLibros();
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
        } elseif (mb_strlen($titulo) > 150) {
            $this->errores[] = 'El título no puede tener más de 150 caracteres.';
        } else {
            $this->libroModel->agregarLibro((int)$_SESSION['usuario_id'], $titulo);
            header('Location: index.php?accion=biblioteca');
            exit;
        }

        $this->cargarLibros();
        return 'bibliotecaview';
    }

    public function cambiarEstado(): string {
        $this->errores = [];
        $this->libros = [];

        if (!isset($_SESSION['usuario_id'])) {
            $this->errores[] = 'Debes iniciar sesión para cambiar el estado.';
            return 'bibliotecaview';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $leido = (int)($_POST['leido'] ?? 0);

            if ($id > 0 && ($leido === 0 || $leido === 1)) {
                $this->libroModel->cambiarEstado($id, (int)$_SESSION['usuario_id'], $leido);
                header('Location: index.php?accion=biblioteca');
                exit;
            }

            $this->errores[] = 'Datos no válidos para cambiar el estado.';
        }

        $this->cargarLibros();
        return 'bibliotecaview';
    }

    public function eliminarLibro(): string {
        $this->errores = [];
        $this->libros = [];

        if (!isset($_SESSION['usuario_id'])) {
            $this->errores[] = 'Debes iniciar sesión para eliminar libros.';
            return 'bibliotecaview';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);

            if ($id > 0) {
                $this->libroModel->eliminarLibro($id, (int)$_SESSION['usuario_id']);
                header('Location: index.php?accion=biblioteca');
                exit;
            }

            $this->errores[] = 'Libro no válido para eliminar.';
        }

        $this->cargarLibros();
        return 'bibliotecaview';
    }
}
