<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config/Config.php';
require_once __DIR__ . '/../src/services/ProductosService.php';
require_once __DIR__ . '/../src/services/SessionService.php';

use config\Config;
use services\ProductosService;
use services\SessionService;
use models\Producto;

// Obtener la instancia de la sesión
$session = SessionService::getInstance();

// Comprobar los permisos de administrador
if (!$session->isAdmin()) {
    header('Location: index.php?permission=0');
    exit;
}

// Obtener la conexión y el servicio de productos
$config = Config::getInstance();
$productosService = new ProductosService($config->db);

// Recoger y validar el ID del producto
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === null || $id === false || $id <= 0) {
    header('Location: index.php?image_error=1');
    exit;
}

// Buscar el producto
$producto = $productosService->findById($id);

// Comprobar si existe
if ($producto === null) {
    header('Location: index.php?image_error=1');
    exit;
}

require_once __DIR__ . '/header.php';
?>

<h1>Actualizar imagen</h1>

<!-- Mostrar los datos del producto -->
<p>ID: <?php echo $producto->id; ?></p>

<p>Marca: <?php echo htmlspecialchars($producto->marca); ?></p>

<p>Modelo: <?php echo htmlspecialchars($producto->modelo); ?></p>

<!-- Mostrar la imagen actual -->
<div class="mb-4">

    <p>Imagen actual:</p>

    <img src="<?php echo htmlspecialchars($producto->imagen ?? Producto::$IMAGEN_DEFAULT); ?>"
         alt="Imagen del producto"
         width="150">

</div>

<!-- Formulario para subir una nueva imagen -->
<form method="post"
      action="update_image_file.php"
      enctype="multipart/form-data">

    <input type="hidden" name="id"
           value="<?php echo $producto->id; ?>">

    <div class="mb-3">

        <label for="imagen" class="form-label">
            Nueva imagen
        </label>

        <input type="file" name="imagen" id="imagen"
               class="form-control"
               accept=".jpg,.jpeg,.png"
               required>

    </div>

    <button type="submit" class="btn btn-success">
        Actualizar imagen
    </button>

    <a href="index.php" class="btn btn-outline-secondary">
        Volver al listado
    </a>

</form>

<?php require_once __DIR__ . '/footer.php'; ?>