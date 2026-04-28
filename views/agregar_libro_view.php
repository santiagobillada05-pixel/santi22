<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Nuevo Libro</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <div class="nav-top">
            <a href="index.php?action=libros">← Volver al Inventario</a>
        </div>
        
        <div class="form-container" style="max-width: 500px; margin: 0 auto;">
            <div class="header-section">
                <h2>Registrar Nuevo Libro</h2>
            </div>

            <form action="index.php?action=guardar_libro" method="POST" class="form-card">
                <div class="form-group">
                    <label for="titulo">Título del Libro:</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Ej. Cien años de soledad" required>
                </div>

                <div class="form-group">
                    <label for="autor">Autor:</label>
                    <input type="text" id="autor" name="autor" placeholder="Ej. Gabriel García Márquez" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Guardar en Inventario</button>
            </form>
        </div>
    </div>
</body>
</html>