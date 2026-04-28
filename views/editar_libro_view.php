<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Libro</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 35px; border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h2 { margin-top: 0; color: #1e293b; font-size: 1.5rem; margin-bottom: 25px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #64748b; font-size: 0.85rem; text-transform: uppercase; }
        input, select { width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 12px; box-sizing: border-box; font-size: 1rem; transition: 0.2s; }
        input:focus { outline: none; border-color: #6366f1; }
        .btn-group { display: flex; gap: 12px; margin-top: 25px; }
        .btn { flex: 1; padding: 14px; border-radius: 12px; font-weight: 700; cursor: pointer; text-align: center; text-decoration: none; border: none; transition: 0.2s; }
        .btn-save { background: #6366f1; color: white; }
        .btn-save:hover { background: #4f46e5; transform: translateY(-2px); }
        .btn-cancel { background: #f1f5f9; color: #64748b; }
        .btn-cancel:hover { background: #e2e8f0; }
    </style>
</head>
<body>

<div class="card">
    <h2>Editar Libro #<?php echo $libro['id_libro']; ?></h2>
    
    <form action="index.php?action=actualizar_libro" method="POST">
        <input type="hidden" name="id_libro" value="<?php echo $libro['id_libro']; ?>">

        <div class="form-group">
            <label>Título</label>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($libro['titulo']); ?>" required>
        </div>

        <div class="form-group">
            <label>Autor</label>
            <input type="text" name="autor" value="<?php echo htmlspecialchars($libro['autor']); ?>" required>
        </div>

        <div class="form-group">
            <label>Género</label>
            <input type="text" name="genero" value="<?php echo htmlspecialchars($libro['genero'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label>Estado</label>
            <select name="disponible">
                <option value="1" <?php echo ($libro['disponible'] == 1) ? 'selected' : ''; ?>>Disponible</option>
                <option value="0" <?php echo ($libro['disponible'] == 0) ? 'selected' : ''; ?>>Prestado</option>
            </select>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-save">Guardar Cambios</button>
            <a href="index.php?action=libros" class="btn btn-cancel">Cancelar</a>
        </div>
    </form>
</div>

</body>
</html>