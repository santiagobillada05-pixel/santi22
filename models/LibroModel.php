<?php
class LibroModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function listar() {
        return $this->db->query("SELECT id_libro, titulo, autor, genero, disponible FROM libros")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM libros WHERE id_libro = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertar($titulo, $autor, $genero, $disponible) {
        $sql = "INSERT INTO libros (titulo, autor, genero, disponible) VALUES (:t, :a, :g, :d)";
        return $this->db->prepare($sql)->execute([':t' => $titulo, ':a' => $autor, ':g' => $genero, ':d' => $disponible]);
    }

    public function actualizar($id, $titulo, $autor, $genero, $disponible) {
        $sql = "UPDATE libros SET titulo=:t, autor=:a, genero=:g, disponible=:d WHERE id_libro=:id";
        return $this->db->prepare($sql)->execute([':t'=>$titulo, ':a'=>$autor, ':g'=>$genero, ':d'=>$disponible, ':id'=>$id]);
    }

    public function borrar($id) {
        return $this->db->prepare("DELETE FROM libros WHERE id_libro = :id")->execute([':id' => $id]);
    }
}