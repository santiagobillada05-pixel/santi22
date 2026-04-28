<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Biblioteca</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

    <div class="dashboard-container">
        <header class="welcome-section">
            <h1>Panel de Administración</h1>
            <p>Bienvenido, <strong><?php echo $_SESSION['usuario']; ?></strong>. ¿Qué deseas gestionar hoy?</p>
        </header>

        <nav class="grid-menu">
            <a href="index.php?action=libros" class="card">
                <h3>📚 Libros</h3>
                <p>Gestionar inventario, títulos y autores.</p>
            </a>

            <a href="index.php?action=socios" class="card">
                <h3>👥 Socios</h3>
                <p>Administrar registros de miembros y datos.</p>
            </a>

            <a href="index.php?action=empleados" class="card">
                <h3>👔 Empleados</h3>
                <p>Controlar el personal y sus cargos.</p>
            </a>

            <a href="index.php?action=prestamos" class="card">
                <h3>📑 Préstamos</h3>
                <p>Registrar nuevas salidas y ver devoluciones.</p>
            </a>
        </nav>

        <footer style="text-align: center;">
            <a href="index.php?action=logout" class="logout-btn">Cerrar Sesión Segura</a>
        </footer>
    </div>

</body>
</html>