<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config/Config.php';
require_once __DIR__ . '/../src/services/ProductosService.php';

use config\Config;
use services\ProductosService;
use models\Producto;

$config = Config::getInstance();

$productosService = new ProductosService($config->db);

$search = $_GET['search'] ?? null;

$productos = $productosService->findAllWithCategoryName($search);

require_once __DIR__ . '/header.php';

?>

<h1>Materiales de Yoga y Meditación</h1>

<form method="get" action="index.php" class="d-flex gap-2 my-4">

    <input type="search"
           name="search"
           class="form-control"
           placeholder="Buscar por marca o modelo..."
           value="<?php echo htmlspecialchars($search ?? ''); ?>">

    <button type="submit" class="btn btn-success">
        Buscar
    </button>

    <a href="index.php" class="btn btn-outline-secondary">
        Limpiar
    </a>

</form>

<div class="table-responsive">

    <table class="table table-striped table-hover align-middle">

        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($productos as $producto) { ?>

                <tr>
                    <td><?php echo $producto->id; ?></td>

                    <td>
                        <img src="<?php echo htmlspecialchars($producto->imagen ?? Producto::$IMAGEN_DEFAULT); ?>"
                             alt="Imagen del producto" width="70">
                    </td>

                    <td><?php echo htmlspecialchars($producto->marca); ?></td>

                    <td><?php echo htmlspecialchars($producto->modelo); ?></td>

                    <td><?php echo htmlspecialchars($producto->descripcion ?? ''); ?></td>

                    <td><?php echo htmlspecialchars($producto->categoriaNombre ?? ''); ?></td>

                    <td><?php echo $producto->precio; ?> €</td>

                    <td><?php echo $producto->stock; ?></td>
                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>

<a href="create.php" class="btn btn-success">
    + Nuevo producto
</a>

<?php

require_once __DIR__ . '/footer.php';

?>