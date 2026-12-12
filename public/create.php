<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config/Config.php';
require_once __DIR__ . '/../src/services/ProductosService.php';
require_once __DIR__ . '/../src/services/CategoriasService.php';
require_once __DIR__ . '/../src/services/SessionService.php';

use config\Config;
use services\ProductosService;
use services\CategoriasService;
use models\Producto;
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
$categoriasService = new CategoriasService($config->db);

$categorias = $categoriasService->findAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $marca = trim($_POST['marca'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    $categoriaId = $_POST['categoria_id'] ?? '';

    $categoriaValida = false;

    foreach ($categorias as $categoria) {
        if ($categoria->getId() === $categoriaId) {
            $categoriaValida = true;
            break;
        }
    }

    if ($marca === '' || $modelo === ''
        || $precio === false || $precio === null || $precio < 0
        || $stock === false || $stock === null || $stock < 0
        || !$categoriaValida) {

        $error = 'Revisa los datos del producto.';

    } else {

        $producto = new Producto();

        $producto->marca = $marca;
        $producto->modelo = $modelo;
        $producto->descripcion = $descripcion;
        $producto->precio = $precio;
        $producto->stock = $stock;
        $producto->categoriaId = $categoriaId;

        try {
            if ($productosService->save($producto)) {
                header('Location: create.php?created=1');
                exit;
            } else {
                $error = 'No se ha podido guardar el producto.';
            }
        } catch (PDOException $e) {
            $error = 'Error al guardar el producto.';
        }
    }
}

require_once __DIR__ . '/header.php';

?>

<h1>Nuevo producto</h1>

<?php if ($error !== '') { ?>

    <div class="alert alert-danger">
        <?php echo htmlspecialchars($error); ?>
    </div>

<?php } ?>

<?php if (($_GET['created'] ?? '') === '1') { ?>

    <div class="alert alert-success">
        Producto creado correctamente.
        <a href="index.php">Ver productos</a>
    </div>

<?php } ?>

<form method="post" action="create.php">

    <div class="mb-3">
        <label for="marca" class="form-label">Marca</label>
        <input type="text" name="marca" id="marca"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="modelo" class="form-label">Modelo</label>
        <input type="text" name="modelo" id="modelo"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea name="descripcion" id="descripcion"
                  class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label for="precio" class="form-label">Precio (€)</label>
        <input type="number" name="precio" id="precio"
               class="form-control" min="0" step="0.01" required>
    </div>

    <div class="mb-3">
        <label for="stock" class="form-label">Stock</label>
        <input type="number" name="stock" id="stock"
               class="form-control" min="0" step="1" required>
    </div>

    <div class="mb-3">
        <label for="categoria_id" class="form-label">Categoría</label>

        <select name="categoria_id" id="categoria_id"
                class="form-select" required>

            <option value="">Selecciona una categoría</option>

            <?php foreach ($categorias as $categoria) { ?>

                <option value="<?php echo htmlspecialchars($categoria->getId()); ?>">
                    <?php echo htmlspecialchars($categoria->nombre); ?>
                </option>

            <?php } ?>

        </select>
    </div>

    <button type="submit" class="btn btn-success">
        Guardar producto
    </button>

    <a href="index.php" class="btn btn-outline-secondary">
        Cancelar
    </a>

</form>

<?php

require_once __DIR__ . '/footer.php';

?>