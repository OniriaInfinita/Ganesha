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

$categorias = $categoriasService->findAll();

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $marca = trim(strip_tags((string) filter_input(INPUT_POST, 'marca')));
    $modelo = trim(strip_tags((string) filter_input(INPUT_POST, 'modelo')));
    $descripcion = trim(strip_tags((string) filter_input(INPUT_POST, 'descripcion')));

    $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    $categoriaId = filter_input(INPUT_POST, 'categoria_id');

   if ($marca === '') {
    $errores['marca'] = 'Introduce una marca.';
    } elseif (mb_strlen($marca) > 255) {
    $errores['marca'] = 'Máximo 255 caracteres.';
    }

    if ($modelo === '') {
    $errores['modelo'] = 'Introduce un modelo.';
    } elseif (mb_strlen($modelo) > 255) {
    $errores['modelo'] = 'Máximo 255 caracteres.';
    }

    if (mb_strlen($descripcion) > 255) {
    $errores['descripcion'] = 'Máximo 255 caracteres.';
    }

    if ($precio === false || $precio === null || $precio < 0) {
        $errores['precio'] = 'Introduce un precio válido.';
    }

    if ($stock === false || $stock === null
        || $stock < 0 || $stock > 2147483647) {
        $errores['stock'] = 'Introduce un stock válido.';
    }


    $categoriaValida = false;

    foreach ($categorias as $categoria) {
        if ($categoria->getId() === $categoriaId) {
            $categoriaValida = true;
            break;
        }
    }

    if (!$categoriaValida) {
        $errores['categoria_id'] = 'Selecciona una categoría válida.';
    }

    if (empty($errores)) {

    $producto->marca = $marca;
    $producto->modelo = $modelo;
    $producto->descripcion = $descripcion;
    $producto->precio = $precio;
    $producto->stock = $stock;
    $producto->categoriaId = $categoriaId;

    try {
        if ($productosService->update($producto)) {
            header('Location: update.php?id=' . $id . '&updated=1');
            exit;
        } else {
            $errores['general'] = 'No se ha podido actualizar el producto.';
        }
    } catch (PDOException $e) {
        $errores['general'] = 'Error al actualizar el producto.';
    }
    }
}

require_once __DIR__ . '/header.php';

?>

<h1>Editar producto</h1>

<?php if (isset($errores['general'])) { ?>

    <div class="alert alert-danger">
        <?php echo htmlspecialchars($errores['general']); ?>
    </div>

<?php } ?>

<?php if (($_GET['updated'] ?? '') === '1') { ?>

    <div class="alert alert-success">
        Producto actualizado correctamente.
        <a href="index.php">Ver productos</a>
    </div>

<?php } ?>


<form method="post" action="update.php?id=<?php echo $id; ?>">

    <div class="mb-3">
    <label for="marca" class="form-label">Marca</label>

    <input type="text" name="marca" id="marca"
           class="form-control <?php echo isset($errores['marca']) ? 'is-invalid' : ''; ?>"
           value="<?php echo htmlspecialchars($marca ?? $producto->marca); ?>"
           maxlength="255"
           required>

    <?php if (isset($errores['marca'])) { ?>

        <div class="invalid-feedback">
            <?php echo htmlspecialchars($errores['marca']); ?>
        </div>

    <?php } ?>

    </div>

        <div class="mb-3">
        <label for="modelo" class="form-label">Modelo</label>

        <input type="text" name="modelo" id="modelo"
            class="form-control <?php echo isset($errores['modelo']) ? 'is-invalid' : ''; ?>"
            value="<?php echo htmlspecialchars($modelo ?? $producto->modelo); ?>"
            maxlength="255"
            required>

        <?php if (isset($errores['modelo'])) { ?>

            <div class="invalid-feedback">
                <?php echo htmlspecialchars($errores['modelo']); ?>
            </div>

        <?php } ?>
    </div>

    <div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>

    <textarea name="descripcion" id="descripcion"
              class="form-control <?php echo isset($errores['descripcion']) ? 'is-invalid' : ''; ?>"
              rows="3" maxlength="255"><?php echo htmlspecialchars($descripcion ?? $producto->descripcion ?? ''); ?></textarea>

    <?php if (isset($errores['descripcion'])) { ?>

        <div class="invalid-feedback">
            <?php echo htmlspecialchars($errores['descripcion']); ?>
        </div>

    <?php } ?>
</div>

    <div class="mb-3">
    <label for="precio" class="form-label">Precio (€)</label>

    <input type="number" name="precio" id="precio"
           class="form-control <?php echo isset($errores['precio']) ? 'is-invalid' : ''; ?>"
           min="0" step="0.01"
           value="<?php echo htmlspecialchars((string) ($_POST['precio'] ?? $producto->precio)); ?>"
           required>

    <?php if (isset($errores['precio'])) { ?>

        <div class="invalid-feedback">
            <?php echo htmlspecialchars($errores['precio']); ?>
        </div>

    <?php } ?>
</div>

    <div class="mb-3">
    <label for="stock" class="form-label">Stock</label>

    <input type="number" name="stock" id="stock"
           class="form-control <?php echo isset($errores['stock']) ? 'is-invalid' : ''; ?>"
           min="0" max="2147483647" step="1"
           value="<?php echo htmlspecialchars((string) ($_POST['stock'] ?? $producto->stock)); ?>"
           required>

    <?php if (isset($errores['stock'])) { ?>

        <div class="invalid-feedback">
            <?php echo htmlspecialchars($errores['stock']); ?>
        </div>

    <?php } ?>
</div>

    <div class="mb-3">
        <label class="form-label">Imagen actual</label>

        <div>
            <img src="<?php echo htmlspecialchars($producto->imagen ?? Producto::$IMAGEN_DEFAULT); ?>"
                 alt="Imagen del producto" width="100">
        </div>

        <input type="text" class="form-control mt-2"
               value="<?php echo htmlspecialchars($producto->imagen ?? Producto::$IMAGEN_DEFAULT); ?>"
               readonly>
    </div>

    <div class="mb-3">
    <label for="categoria_id" class="form-label">Categoría</label>

    <select name="categoria_id" id="categoria_id"
            class="form-select <?php echo isset($errores['categoria_id']) ? 'is-invalid' : ''; ?>"
            required>

        <option value="">Selecciona una categoría</option>

        <?php foreach ($categorias as $categoria) { ?>

            <option value="<?php echo htmlspecialchars($categoria->getId()); ?>"
                <?php if ($categoria->getId() === ($categoriaId ?? $producto->categoriaId)) {
                    echo 'selected';
                } ?>>
                <?php echo htmlspecialchars($categoria->nombre); ?>
            </option>

        <?php } ?>

    </select>

    <?php if (isset($errores['categoria_id'])) { ?>

        <div class="invalid-feedback">
            <?php echo htmlspecialchars($errores['categoria_id']); ?>
        </div>

    <?php } ?>
</div>

    <button type="submit" class="btn btn-success">
        Guardar cambios
    </button>

    <a href="index.php" class="btn btn-outline-secondary">
        Cancelar
    </a>

</form>

<?php

require_once __DIR__ . '/footer.php';

?>