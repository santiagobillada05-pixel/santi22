<?php
class PrestamoModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function listar() {
        $sql = "SELECT id_prestamo, id_libro, id_socio, id_empleado, fecha_prestamo, fecha_devolucion FROM prestamos";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Esta es la función que faltaba para procesar el guardado
    public function insertar($id_l, $id_s, $id_e, $f_p, $f_d) {
        $sql = "INSERT INTO prestamos (id_libro, id_socio, id_empleado, fecha_prestamo, fecha_devolucion) 
                VALUES (:id_l, :id_s, :id_e, :f_p, :f_d)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_l' => $id_l,
            ':id_s' => $id_s,
            ':id_e' => $id_e,
            ':f_p' => $f_p,
            ':f_d' => $f_d
        ]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM prestamos WHERE id_prestamo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}