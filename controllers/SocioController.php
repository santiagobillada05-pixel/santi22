<?php
class SocioController {
    private $modelo;

    public function __construct($pdo) {
        require_once "models/SocioModel.php";
        $this->modelo = new SocioModel($pdo);
    }

    public function listar() {
        $socios = $this->modelo->listar();
        require_once "views/socios_view.php";
    }

    public function agregar() {
        require_once "views/agregar_socio_view.php";
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelo->insertar($_POST['nombre'], $_POST['correo']);
            header("Location: index.php?action=socios");
        }
    }

    public function editar($id) {
        $socio = $this->modelo->obtenerPorId($id);
        require_once "views/editar_socio_view.php";
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelo->actualizar($_POST['id_socio'], $_POST['nombre'], $_POST['correo']);
            header("Location: index.php?action=socios");
        }
    }

    public function eliminar($id) {
        $this->modelo->eliminar($id);
        header("Location: index.php?action=socios");
    }
}