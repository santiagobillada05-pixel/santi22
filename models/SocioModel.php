<?php
class SocioModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function listar() {
        $sql = "SELECT id_socio, nombre, correo FROM socios";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM socios WHERE id_socio = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertar($nombre, $correo) {
        $sql = "INSERT INTO socios (nombre, correo) VALUES (:nombre, :correo)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nombre' => $nombre, ':correo' => $correo]);
    }

    public function actualizar($id, $nombre, $correo) {
        $sql = "UPDATE socios SET nombre = :nombre, correo = :correo WHERE id_socio = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nombre' => $nombre, ':correo' => $correo, ':id' => $id]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM socios WHERE id_socio = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}