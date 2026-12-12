<?php

require_once __DIR__ . '/../src/services/SessionService.php';

use services\SessionService;

// Obtener la instancia de la sesión
$session = SessionService::getInstance();

// Cerrar la sesión
$session->logout();

// Volver al listado de productos
header('Location: index.php');
exit;