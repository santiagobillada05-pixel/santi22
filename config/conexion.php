<?php
// Configuración de la base de datos
$host = 'localhost';
$db   = 'biblioteca';
$user = 'root';
$pass = '12345';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
     // Creamos la instancia de PDO
     $pdo = new PDO($dsn, $user, $pass);
     
     // Configuramos para que lance excepciones en caso de error
     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     
     // Configuramos para que los resultados se devuelvan como arrays asociativos por defecto
     $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
     
} catch (\PDOException $e) {
     // Si hay un error, detenemos el sistema y mostramos el mensaje
     die("Error crítico de conexión: " . $e->getMessage());
}
?>