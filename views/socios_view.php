<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Socios</title>
    <link rel="stylesheet" href="css/estilos.css"> </head>
<body>
    <div class="container">
        <div class="nav-top"><a href="index.php?action=dashboard">← Inicio</a></div>
        <div class="header-section">
            <h2>Gestión de Socios</h2>
            <a href="index.php?action=agregar_socio" class="btn btn-primary">+ Nuevo Socio</a>
        </div>
        <table>
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach ($socios as $s): ?>
                <tr>
                    <td>#<?php echo $s['id_socio']; ?></td>
                    <td><?php echo htmlspecialchars($s['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($s['correo']); ?></td>
                    <td>
                        <a href="index.php?action=editar_socio&id=<?php echo $s['id_socio']; ?>" class="btn-edit">Editar</a>
                        <a href="index.php?action=eliminar_socio&id=<?php echo $s['id_socio']; ?>" class="btn-delete">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>