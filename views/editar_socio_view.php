<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Socio</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <div class="nav-top">
            <a href="index.php?action=socios">← Volver a la lista</a>
        </div>
        
        <div class="form-container" style="max-width: 450px; margin: 0 auto;">
            <div class="header-section">
                <h2>Actualizar Datos del Socio</h2>
            </div>

            <form action="index.php?action=actualizar_socio" method="POST" class="form-card">
                <input type="hidden" name="id_socio" value="<?php echo $socio['id_socio']; ?>">

                <div class="form-group">
                    <label>Nombre del Socio:</label>
                    <input type="text" name="nombre" value="<?php echo htmlspecialchars($socio['nombre']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Correo Electrónico:</label>
                    <input type="email" name="correo" value="<?php echo htmlspecialchars($socio['correo']); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Actualizar Socio</button>
            </form>
        </div>
    </div>
</body>
</html>