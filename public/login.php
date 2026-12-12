<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config/Config.php';
require_once __DIR__ . '/../src/services/UsersService.php';
require_once __DIR__ . '/../src/services/SessionService.php';

use config\Config;
use services\UsersService;
use services\SessionService;

// Obtener las instancias de los servicios
$config = Config::getInstance();
$usersService = UsersService::getInstance($config->db);
$session = SessionService::getInstance();

$error = '';

// Comprobar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recoger los datos del formulario
    $username = trim(strip_tags((string) filter_input(INPUT_POST, 'username')));
    $password = (string) filter_input(INPUT_POST, 'password');

    // Comprobar que los campos no estén vacíos
    if ($username === '' || $password === '') {

        $error = 'Introduce el usuario y la contraseña.';

    } else {

        try {

            // Autenticar al usuario
            $user = $usersService->authenticate($username, $password);

            // Guardar los datos en la sesión
            $session->login($user);

            // Volver al listado de productos
            header('Location: index.php');
            exit;

        } catch (Exception $e) {

            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}

require_once __DIR__ . '/header.php';
?>

<div class="row justify-content-center mt-5">

    <div class="col-md-5">

        <h1 class="text-center mb-4">Iniciar sesión</h1>

        <?php if ($error !== '') { ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php } ?>

        <form method="post" action="login.php">

            <div class="mb-3">
                <label for="username" class="form-label">Usuario</label>
                <input type="text" name="username" id="username"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" name="password" id="password"
                       class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">
                Iniciar sesión
            </button>

            <a href="index.php" class="btn btn-outline-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>