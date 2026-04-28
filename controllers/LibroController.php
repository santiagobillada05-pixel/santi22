<?php
require_once "models/LibroModel.php";

class LibroController {
    private $modelo;

    public function __construct($pdo) {
        $this->modelo = new LibroModel($pdo);
    }

    public function listar() {
        $libros = $this->modelo->listar();
        require_once "views/libros_view.php";
    }

    public function agregar() {
        require_once "views/agregar_libro_view.php";
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelo->insertar($_POST['titulo'], $_POST['autor'], $_POST['genero'], $_POST['disponible']);
            header("Location: index.php?action=libros");
        }
    }

    public function editar($id) {
        $libro = $this->modelo->obtenerPorId($id); // Se define $libro para la vista
        if ($libro) {
            require_once "views/editar_libro_view.php";
        } else {
            header("Location: index.php?action=libros");
        }
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelo->actualizar($_POST['id_libro'], $_POST['titulo'], $_POST['autor'], $_POST['genero'], $_POST['disponible']);
            header("Location: index.php?action=libros");
        }
    }

    public function eliminar($id) {
        if ($id) $this->modelo->borrar($id);
        header("Location: index.php?action=libros");
    }
}