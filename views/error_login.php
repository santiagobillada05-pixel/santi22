<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>¡ACCESO DENEGADO!</title>
    <style>
        body {
            background-color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
            color: white;
        }
        .error-container {
            text-align: center;
            padding: 50px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid #ef4444;
            border-radius: 20px;
            box-shadow: 0 0 50px rgba(239, 68, 68, 0.2);
            max-width: 450px;
        }
        .icon { font-size: 80px; margin-bottom: 20px; }
        h1 { font-size: 28px; text-transform: uppercase; letter-spacing: 2px; color: #ef4444; }
        p { color: #94a3b8; line-height: 1.6; margin-bottom: 30px; }
        .btn-retry {
            background: #ef4444;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-retry:hover { background: #dc2626; box-shadow: 0 0 20px rgba(239, 68, 68, 0.5); }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="icon">🚫</div>
        <h1>Acceso Denegado</h1>
        <p>El usuario no existe en nuestra base de datos o la contraseña es incorrecta. Por seguridad, la IP ha sido registrada.</p>
        <a href="index.php?action=login" class="btn-retry">INTENTAR DE NUEVO</a>
    </div>
</body>
</html>