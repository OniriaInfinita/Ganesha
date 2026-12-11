<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config/Config.php';
require_once __DIR__ . '/../src/services/ProductosService.php';

use config\Config;
use services\ProductosService;
use models\Producto;

$config = Config::getInstance();

$productosService = new ProductosService($config->db);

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

require_once __DIR__ . '/header.php';

?>

<h1>Detalles del producto</h1>

<div class="row mt-4">

    <div class="col-md-4">

        <img src="<?php echo htmlspecialchars($producto->imagen ?? Producto::$IMAGEN_DEFAULT); ?>"
             alt="Imagen del producto"
             class="img-fluid rounded">

    </div>

    <div class="col-md-8">

        <dl class="row">

            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9"><?php echo $producto->id; ?></dd>

            <dt class="col-sm-3">Marca</dt>
            <dd class="col-sm-9"><?php echo htmlspecialchars($producto->marca); ?></dd>

            <dt class="col-sm-3">Modelo</dt>
            <dd class="col-sm-9"><?php echo htmlspecialchars($producto->modelo); ?></dd>

            <dt class="col-sm-3">Descripción</dt>
            <dd class="col-sm-9"><?php echo htmlspecialchars($producto->descripcion ?? ''); ?></dd>

            <dt class="col-sm-3">Precio</dt>
            <dd class="col-sm-9"><?php echo $producto->precio; ?> €</dd>

            <dt class="col-sm-3">Stock</dt>
            <dd class="col-sm-9"><?php echo $producto->stock; ?></dd>

            <dt class="col-sm-3">Categoría</dt>
            <dd class="col-sm-9"><?php echo htmlspecialchars($producto->categoriaNombre ?? ''); ?></dd>

        </dl>

    </div>

</div>

<a href="index.php" class="btn btn-success mt-3">
    Volver al listado
</a>

<?php

require_once __DIR__ . '/footer.php';

?>