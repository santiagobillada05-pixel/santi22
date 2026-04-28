<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Socio</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <div class="nav-top">
            <a href="index.php?action=socios">← Volver a la lista</a>
        </div>
        
        <div class="form-container" style="max-width: 450px; margin: 0 auto;">
            <div class="header-section">
                <h2>Registrar Nuevo Socio</h2>
            </div>

            <form action="index.php?action=guardar_socio" method="POST" class="form-card">
                <div class="form-group">
                    <label for="nombre">Nombre del Socio:</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Nombre completo" required>
                </div>

                <div class="form-group">
                    <label for="correo">Correo Electrónico:</label>
                    <input type="email" id="correo" name="correo" placeholder="correo@ejemplo.com" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Registrar Socio</button>
            </form>
        </div>
    </div>
</body>
</html>