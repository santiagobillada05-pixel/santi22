<?php
class EmpleadoModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function listar() {
        $sql = "SELECT id_empleado, nombre, cargo FROM empleados";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM empleados WHERE id_empleado = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertar($nombre, $cargo) {
        $sql = "INSERT INTO empleados (nombre, cargo) VALUES (:nombre, :cargo)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nombre' => $nombre, ':cargo' => $cargo]);
    }

    public function actualizar($id, $nombre, $cargo) {
        $sql = "UPDATE empleados SET nombre = :nombre, cargo = :cargo WHERE id_empleado = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nombre' => $nombre, ':cargo' => $cargo, ':id' => $id]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM empleados WHERE id_empleado = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}