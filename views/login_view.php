<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Biblioteca</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="form-card" style="margin-top: 100px; background: white;">
        <h2 style="text-align: center;">Acceso al Sistema</h2>
        <form action="index.php?action=procesar" method="POST">
            <label>Usuario:</label>
            <input type="text" name="usuario" required>
            <label>Contraseña:</label>
            <input type="password" name="password" required>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Ingresar</button>
        </form>
    </div>
</body>
</html>