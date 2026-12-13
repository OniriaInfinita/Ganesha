<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config/Config.php';
require_once __DIR__ . '/../src/services/ProductosService.php';
require_once __DIR__ . '/../src/services/SessionService.php';

use config\Config;
use services\ProductosService;
use models\Producto;
use services\SessionService;

$config = Config::getInstance();

$productosService = new ProductosService($config->db);

// Obtener la instancia de la sesión
$session = SessionService::getInstance();

// Incrementar el contador de visitas al listado
$session->incrementVisits();

$search = $_GET['search'] ?? null;

$productos = $productosService->findAllWithCategoryName($search);

require_once __DIR__ . '/header.php';

?>

<h1>Materiales de Yoga y Meditación</h1>

<!-- Mensaje personalizado de bienvenida -->
<p>
    Bienvenido/a,
    <?php echo htmlspecialchars($session->getUsername()); ?>
</p>

<!-- Aviso si el usuario no tiene permisos -->
<?php if (($_GET['permission'] ?? '') === '0') { ?>

    <div class="alert alert-warning">
        No tienes permisos para realizar esta operación.
    </div>

<?php } ?>

<?php if (($_GET['image_error'] ?? '') === '1') { ?>

    <div class="alert alert-danger">
        No se ha podido actualizar la imagen.
    </div>

<?php } ?>

<?php if (($_GET['deleted'] ?? '') === '1') { ?>

    <div class="alert alert-success">
        Producto eliminado correctamente.
    </div>

<?php } elseif (($_GET['deleted'] ?? '') === '0') { ?>

    <div class="alert alert-danger">
        No se ha podido eliminar el producto.
    </div>

<?php } ?>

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
                <th>Acciones</th>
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

                    <td>
                        <div class="d-flex gap-2">

                            <a href="details.php?id=<?php echo $producto->id; ?>"
                            class="btn btn-info btn-sm">
                                Detalles
                            </a>

                            <a href="update.php?id=<?php echo $producto->id; ?>"
                            class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <a href="update-image.php?id=<?php echo $producto->id; ?>"
                            class="btn btn-secondary btn-sm">Cambiar imagen</a>

                            <form method="post"
                                action="delete.php?id=<?php echo $producto->id; ?>">

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Eliminar
                                </button>

                            </form>

                        </div>
                    </td>
                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>

<a href="create.php" class="btn btn-success">
    + Nuevo producto
</a>

<!-- Mostrar información si el usuario está autenticado -->
<?php if ($session->isLoggedIn()) { ?>

    <div class="mt-4">
        <p>
            Número de visitas:
            <?php echo $session->getVisits(); ?>
        </p>

        <p>
            Último login:
            <?php echo htmlspecialchars($session->getLastLogin()); ?>
        </p>
    </div>

<?php } ?>

<?php

require_once __DIR__ . '/footer.php';

?>