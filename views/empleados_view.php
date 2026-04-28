<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Empleados</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <div class="nav-top"><a href="index.php?action=dashboard">← Volver al Inicio</a></div>
        <div class="header-section">
            <h2>Nómina de Empleados</h2>
            <a href="index.php?action=agregar_empleado" class="btn btn-primary">+ Nuevo Empleado</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Cargo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($empleados as $e): ?>
                <tr>
                    <td>#<?php echo $e['id_empleado']; ?></td>
                    <td><?php echo htmlspecialchars($e['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($e['cargo']); ?></td>
                    <td>
                        <a href="index.php?action=editar_empleado&id=<?php echo $e['id_empleado']; ?>" class="btn-edit">Editar</a>
                        <a href="index.php?action=eliminar_empleado&id=<?php echo $e['id_empleado']; ?>" class="btn-delete" onclick="return confirm('¿Borrar empleado?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>