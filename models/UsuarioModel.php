<?php
class UsuarioModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function buscarUsuario($user_input, $pass_input) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE usuario = :u LIMIT 1");
            $stmt->execute([':u' => $user_input]);
            $user_db = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verificamos si la clave coincide (asumiendo texto plano por ahora)
            if ($user_db && $pass_input == $user_db['password']) {
                return $user_db;
            }
            return false;
        } catch (PDOException $e) {
            return null;
        }
    }
}