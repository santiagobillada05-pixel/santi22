<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Empleado</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <div class="nav-top">
            <a href="index.php?action=empleados">← Volver a la lista</a>
        </div>
        
        <div class="form-container" style="max-width: 450px; margin: 0 auto;">
            <div class="header-section">
                <h2>Registrar Empleado</h2>
            </div>

            <form action="index.php?action=guardar_empleado" method="POST" class="form-card">
                <div class="form-group">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Ej. Juan Pérez" required>
                </div>

                <div class="form-group">
                    <label for="cargo">Cargo / Puesto:</label>
                    <input type="text" id="cargo" name="cargo" placeholder="Ej. Bibliotecario" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Guardar Empleado</button>
            </form>
        </div>
    </div>
</body>
</html>