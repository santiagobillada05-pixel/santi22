<?php
class EmpleadoController {
    private $modelo;

    public function __construct($pdo) {
        require_once "models/EmpleadoModel.php";
        $this->modelo = new EmpleadoModel($pdo);
    }

    public function listar() {
        $empleados = $this->modelo->listar();
        require_once "views/empleados_view.php";
    }

    public function agregar() {
        require_once "views/agregar_empleado_view.php";
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelo->insertar($_POST['nombre'], $_POST['cargo']);
            header("Location: index.php?action=empleados");
        }
    }

    public function editar($id) {
        $empleado = $this->modelo->obtenerPorId($id);
        require_once "views/editar_empleado_view.php";
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelo->actualizar($_POST['id_empleado'], $_POST['nombre'], $_POST['cargo']);
            header("Location: index.php?action=empleados");
        }
    }

    public function eliminar($id) {
        $this->modelo->eliminar($id);
        header("Location: index.php?action=empleados");
    }
}