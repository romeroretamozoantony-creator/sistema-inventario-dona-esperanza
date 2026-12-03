<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font elegante -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title>Sistema de Ventas</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 0;
        }

        .welcome-container {
            background: #ffffff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
            text-align: center;
            max-width: 800px;
            margin: 50px auto;
            animation: fadeIn 0.7s ease;
        }

        .welcome-icon i {
            font-size: 70px;
            color: #3498db;
            margin-bottom: 15px;
        }

        .welcome-title {
            font-size: 34px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .welcome-container .lead {
            font-size: 18px;
            color: #555;
            margin: 15px 0;
            line-height: 1.6;
        }

        .welcome-container p {
            font-size: 16px;
            color: #666;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    <div class="welcome-container">
        <div class="welcome-icon">
            <i class="fa-solid fa-store"></i>
        </div>

        <div class="welcome-title">
            ¡Bienvenido(a), 
            <?php echo isset($_SESSION["misesion"]) ? $_SESSION["misesion"] : 'Usuario'; ?>!
        </div>

        <p class="lead">
            Este es el sistema de ventas de <strong>Tu Tienda</strong>. Aquí podrás gestionar clientes,
            vendedores, productos, almacenes y mucho más. Navega por el menú lateral para comenzar a
            explorar todas las funcionalidades.
        </p>

        <p>
            ¡Esperamos que tengas una experiencia agradable!
        </p>
    </div>

</body>
</html>
