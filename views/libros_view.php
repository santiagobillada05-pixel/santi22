<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libros</title>
    <link rel="stylesheet" href="css/estilos.css"> </head>
<body>
    <div class="container">
        <div class="nav-top"><a href="index.php?action=dashboard">← Inicio</a></div>
        <div class="header-section">
            <h2>Inventario de Libros</h2>
            <a href="index.php?action=agregar_libro" class="btn btn-primary">+ Nuevo Libro</a>
        </div>
        <table>
            <thead>
                <tr><th>ID</th><th>Título</th><th>Autor</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach ($libros as $l): ?>
                <tr>
                    <td><?php echo $l['id_libro']; ?></td>
                    <td><?php echo htmlspecialchars($l['titulo']); ?></td>
                    <td><?php echo htmlspecialchars($l['autor']); ?></td>
                    <td>
                        <a href="index.php?action=editar_libro&id=<?php echo $l['id_libro']; ?>" class="btn-edit">Editar</a>
                        <a href="index.php?action=eliminar_libro&id=<?php echo $l['id_libro']; ?>" class="btn-delete" onclick="return confirm('¿Borrar libro?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>