<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config/Config.php';
require_once __DIR__ . '/../src/services/ProductosService.php';
require_once __DIR__ . '/../src/services/SessionService.php';

use config\Config;
use services\ProductosService;
use services\SessionService;

// Comprobar los permisos de administrador
$session = SessionService::getInstance();

if (!$session->isAdmin()) {
    header('Location: index.php?permission=0');
    exit;
}

// Comprobar que se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Obtener la configuración y el servicio
$config = Config::getInstance();
$productosService = new ProductosService($config->db);

// Recoger y validar el ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === null || $id === false || $id <= 0) {
    header('Location: index.php?image_error=1');
    exit;
}

// Buscar el producto
$producto = $productosService->findById($id);

if ($producto === null) {
    header('Location: index.php?image_error=1');
    exit;
}

// Comprobar que la imagen se ha recibido sin errores
if (!isset($_FILES['imagen']) ||
    $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {

    header('Location: index.php?image_error=1');
    exit;
}

// Obtener los datos del archivo
$archivo = $_FILES['imagen'];
$nombre = $archivo['name'];
$tmpPath = $archivo['tmp_name'];

// Obtener el tipo real del archivo
$fileInfo = finfo_open(FILEINFO_MIME_TYPE);
$detectedType = finfo_file($fileInfo, $tmpPath);
finfo_close($fileInfo);

// Obtener la extensión en minúsculas
$extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));

// Tipos y extensiones permitidos
$allowedTypes = ['image/jpeg', 'image/png'];
$allowedExtensions = ['jpg', 'jpeg', 'png'];

// Comprobar el tipo real y la extensión
if (!in_array($detectedType, $allowedTypes, true) ||
    !in_array($extension, $allowedExtensions, true)) {

    header('Location: index.php?image_error=1');
    exit;
}

// Generar el nuevo nombre mediante el UUID del producto
$nuevoNombre = $producto->uuid . '.' . $extension;

// Preparar la ruta física de destino
$rutaDestino = $config->uploadPath . $nuevoNombre;

// Mover la imagen a la carpeta uploads
if (!move_uploaded_file($tmpPath, $rutaDestino)) {
    header('Location: index.php?image_error=1');
    exit;
}

// Guardar la URL de la imagen en el objeto Producto
$producto->imagen = $config->uploadUrl . $nuevoNombre;

// Actualizar la imagen en la base de datos
try {

    if ($productosService->update($producto)) {
        header('Location: update-image.php?id=' . $id);
        exit;
    }

} catch (PDOException $e) {

    header('Location: index.php?image_error=1');
    exit;
}

header('Location: index.php?image_error=1');
exit;