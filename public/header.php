<?php

require_once __DIR__ . '/../src/services/SessionService.php';

use services\SessionService;

// Obtener la instancia de la sesión
$session = SessionService::getInstance();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Ganesha · Yoga y Meditación</title>

    <link rel="icon" href="favicon.ico" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f3f7f3;
            color: #29433a;
        }

        .navbar {
            background-color: #648e79;
        }

        .navbar-brand {
            font-family: Georgia, serif;
            font-size: 28px;
        }

        h1, h2 {
            font-family: Georgia, serif;
        }

        .btn-success {
            background-color: #4b7562;
            border-color: #4b7562;
        }

        /* Botones de acciones en tonos pastel */

        .btn-info {
            background-color: #d2e7db;
            border-color: #d2e7db;
            color: #29433a;
        }

        .btn-warning {
            background-color: #e3d8f1;
            border-color: #e3d8f1;
            color: #29433a;
        }

        .btn-secondary {
            background-color: #dce8f3;
            border-color: #dce8f3;
            color: #29433a;
        }

        .btn-danger {
            background-color: #f2d6dc;
            border-color: #f2d6dc;
            color: #29433a;
        }

        /* Colores al pasar el ratón */

        .btn-info:hover {
            background-color: #b7d5c4;
            border-color: #b7d5c4;
            color: #29433a;
        }

        .btn-warning:hover {
            background-color: #cdbce6;
            border-color: #cdbce6;
            color: #29433a;
        }

        .btn-secondary:hover {
            background-color: #c3d6e8;
            border-color: #c3d6e8;
            color: #29433a;
        }

        .btn-danger:hover {
            background-color: #e8bbc5;
            border-color: #e8bbc5;
            color: #29433a;
        }

        /* Separación entre las columnas de la tabla */
        .table th,
        .table td {
            padding: 12px;
        }

        /* Evitar saltos de línea en precios y botones de acciones */
        .table td:nth-child(7),
        .table td:last-child .btn {
            white-space: nowrap;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <a class="navbar-brand" href="index.php">
                <img src="logo.png" alt="Ganesha"
                     width="50" height="50">
                Ganesha
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menu"
                    aria-controls="menu"
                    aria-expanded="false"
                    aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            Productos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="create.php">
                            Nuevo producto
                        </a>
                    </li>
                </ul>

    <!-- Mostrar Login o Logout según el estado de la sesión -->
    <?php if ($session->isLoggedIn()) { ?>

        <a class="nav-link text-white me-3" href="logout.php">
            Logout
        </a>

    <?php } else { ?>

        <a class="nav-link text-white me-3" href="login.php">
            Login
        </a>

    <?php } ?>

    <!-- Mostrar el nombre del usuario -->
    <span class="navbar-text text-white">
        <?php echo htmlspecialchars($session->getUsername()); ?>
    </span>

            </div>
        </div>
    </nav>

    <main class="container mt-4">