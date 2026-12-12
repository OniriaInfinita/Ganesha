<?php

namespace services;
use models\User;

require_once __DIR__ . '/../models/User.php';

class SessionService
{
    // Atributos
    private static $instance;

    // Tiempo máximo de inactividad: una hora
    private $expireAfterSeconds = 3600;

   // Constructor privado: iniciar o recuperar la sesión
    private function __construct()
    {
        session_start();

        // Comprobar si ha transcurrido una hora de inactividad
        if (isset($_SESSION['lastActivity']) &&
            (time() - $_SESSION['lastActivity']) >= $this->expireAfterSeconds) {

            session_unset();
        }

        // Inicializar los datos si todavía no existen
        if (!isset($_SESSION['loggedIn'])) {

            $_SESSION['loggedIn'] = false;
            $_SESSION['username'] = 'Invitado';
            $_SESSION['isAdmin'] = false;
            $_SESSION['visits'] = 0;
            $_SESSION['lastLogin'] = null;
        }

        // Actualizar la hora de la última actividad
        $_SESSION['lastActivity'] = time();
    }

    // Singleton: obtener una única instancia
    public static function getInstance(): SessionService
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    // Guardar los datos del usuario autenticado
    public function login(User $user)
    {
        // Guardar la identificación del usuario
        $_SESSION['loggedIn'] = true;
        $_SESSION['username'] = $user->username;

        // Comprobar si tiene el rol ADMIN
        $_SESSION['isAdmin'] = in_array('ADMIN', $user->roles, true);

        // Guardar la fecha del login y la última actividad
        $_SESSION['lastLogin'] = date('d/m/Y H:i:s');
        $_SESSION['lastActivity'] = time();
    }

    // Cerrar la sesión del usuario
    public function logout()
    {
        // Eliminar las variables de sesión
        session_unset();

        // Destruir la sesión
        session_destroy();
    }

        // Comprobar si el usuario ha iniciado sesión
    public function isLoggedIn()
    {
        return $_SESSION['loggedIn'];
    }

    // Obtener el nombre del usuario
    public function getUsername()
    {
        return $_SESSION['username'];
    }

    // Comprobar si es administrador
    public function isAdmin()
    {
        return $_SESSION['isAdmin'];
    }

    // Incrementar el número de visitas
    public function incrementVisits()
    {
        $_SESSION['visits']++;
    }

    // Obtener el número de visitas
    public function getVisits()
    {
        return $_SESSION['visits'];
    }

    // Obtener la fecha del último login
    public function getLastLogin()
    {
        return $_SESSION['lastLogin'];
    }

}