<?php
class LoginController {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function login() {
        // Carga la pantalla visual del login
        require_once "views/login_view.php";
    }

    public function procesar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = $_POST['usuario'];
            $pass = $_POST['password'];

            // Consulta preparada para evitar inyecciones SQL
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE usuario = :u AND password = :p LIMIT 1");
            $stmt->execute([':u' => $user, ':p' => $pass]);
            $usuarioValido = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuarioValido) {
                // Se guarda el nombre en la sesión
                $_SESSION['usuario'] = $usuarioValido['usuario'];
                header("Location: index.php?action=dashboard");
                exit();
            } else {
                // Redirigir con error si los datos no coinciden
                header("Location: index.php?action=login&error=1");
                exit();
            }
        }
    }
}