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

    <link rel="icon" href="logo.png" type="image/png">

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