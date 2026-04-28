<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Empleado</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <div class="nav-top">
            <a href="index.php?action=empleados">← Volver a la lista</a>
        </div>
        
        <div class="form-container" style="max-width: 450px; margin: 0 auto;">
            <div class="header-section">
                <h2>Actualizar Empleado</h2>
            </div>

            <form action="index.php?action=actualizar_empleado" method="POST" class="form-card">
                <input type="hidden" name="id_empleado" value="<?php echo $empleado['id_empleado']; ?>">

                <div class="form-group">
                    <label>Nombre Completo:</label>
                    <input type="text" name="nombre" value="<?php echo htmlspecialchars($empleado['nombre']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Cargo:</label>
                    <input type="text" name="cargo" value="<?php echo htmlspecialchars($empleado['cargo']); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Guardar Cambios</button>
            </form>
        </div>
    </div>
</body>
</html>