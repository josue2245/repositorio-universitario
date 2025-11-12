<?php
include __DIR__ . '/encabezado.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Tesis - Repositorio Institucional</title>
    <link rel="stylesheet" href="/repositorio/estilos/pie.css">
    <style>
        body {
            background-image: url('../img/3.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            position: relative;
            display: flex;
            flex-direction: column;
            margin: 0;
            padding: 0;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 0;
            pointer-events: none;
        }
        .search-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }
        .search-container h1 {
            text-align: center;
            color: #ffffff !important;
            margin-bottom: 2rem;
            font-weight: 900;
            font-size: 2.5rem;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.8), 0 2px 5px rgba(255, 255, 255, 0.2);
            position: absolute;
            top: -5rem;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: .5rem;
            font-weight: 600;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: .75rem;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-group input:focus {
            border-color: #00897b;
            box-shadow: 0 0 0 0.2rem rgba(0, 137, 123, 0.25);
            outline: none;
        }
        .btn-submit {
            display: block;
            width: 100%;
            padding: .75rem;
            background: linear-gradient(45deg, #004d40, #00897b);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 77, 64, 0.4);
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 77, 64, 0.6);
        }
    </style>
</head>
<body>
    <div class="search-container">
        <h1>Búsqueda de Tesis</h1>
        <form action="/repositorio/controlador/api_buscar_tesis.php" method="GET">
            <div class="form-group">
                <label for="query">Término de búsqueda</label>
                <input type="text" id="query" name="query" placeholder="Buscar por título, autor, palabra clave...">
            </div>
            <button type="submit" class="btn-submit">Buscar</button>
        </form>
    </div>

<?php include __DIR__ . '/pie.php'; ?>
</body>
</html>
