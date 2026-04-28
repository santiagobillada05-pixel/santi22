<?php
class PrestamoController {
    private $modelo;

    public function __construct($pdo) {
        require_once "models/PrestamoModel.php";
        $this->modelo = new PrestamoModel($pdo);
    }

    public function listar() {
        $prestamos = $this->modelo->listar();
        require_once "views/prestamos_view.php";
    }

    public function agregar() {
        require_once "views/agregar_prestamo_view.php";
    }

    // Esta función conecta el index con el modelo
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_libro    = $_POST['id_libro'];
            $id_socio    = $_POST['id_socio'];
            $id_empleado = $_POST['id_empleado'];
            $fecha_p     = $_POST['fecha_p'];
            $fecha_d     = $_POST['fecha_d'];

            // Llamamos al modelo para insertar
            $resultado = $this->modelo->insertar($id_libro, $id_socio, $id_empleado, $fecha_p, $fecha_d);

            if ($resultado) {
                header("Location: index.php?action=prestamos");
            } else {
                echo "Error al guardar el préstamo.";
            }
        }
    }

    public function eliminar($id) {
        $this->modelo->eliminar($id);
        header("Location: index.php?action=prestamos");
    }
}