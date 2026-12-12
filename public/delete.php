<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config/Config.php';
require_once __DIR__ . '/../src/services/ProductosService.php';
require_once __DIR__ . '/../src/services/SessionService.php';

use config\Config;
use services\ProductosService;
use services\SessionService;

// Obtener la instancia de la sesión
$session = SessionService::getInstance();

// Comprobar los permisos de administrador
if (!$session->isAdmin()) {
    header('Location: index.php?permission=0');
    exit;
}

$config = Config::getInstance();

$productosService = new ProductosService($config->db);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === null || $id === false || $id <= 0) {
    header('Location: index.php');
    exit;
}

$producto = $productosService->findById($id);

if ($producto === null) {
    header('Location: index.php');
    exit;
}

try {
    if ($productosService->deleteById($id)) {
        header('Location: index.php?deleted=1');
        exit;
    } else {
        header('Location: index.php?deleted=0');
        exit;
    }
} catch (PDOException $e) {
    header('Location: index.php?deleted=0');
    exit;
}