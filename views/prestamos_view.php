<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Préstamos</title>
    <link rel="stylesheet" href="css/estilos.css"> </head>
<body>
    <div class="container">
        <div class="nav-top"><a href="index.php?action=dashboard">← Inicio</a></div>
        <div class="header-section">
            <h2>Control de Préstamos</h2>
            <a href="index.php?action=agregar_prestamo" class="btn btn-primary">+ Registrar Préstamo</a>
        </div>
        <table>
            <thead>
                <tr><th>Libro</th><th>Socio</th><th>Empleado</th><th>Fecha P.</th><th>Fecha D.</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach ($prestamos as $p): ?>
                <tr>
                    <td><?php echo $p['id_libro']; ?></td>
                    <td><?php echo $p['id_socio']; ?></td>
                    <td><?php echo $p['id_empleado']; ?></td>
                    <td><?php echo $p['fecha_prestamo']; ?></td>
                    <td><?php echo $p['fecha_devolucion'] ?? 'Pendiente'; ?></td>
                    <td>
                        <a href="index.php?action=eliminar_prestamo&id=<?php echo $p['id_prestamo']; ?>" class="btn-delete" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>