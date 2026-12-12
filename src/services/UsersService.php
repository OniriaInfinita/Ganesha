<?php

namespace services;

use Exception;
use models\User;
use PDO;

require_once __DIR__ . '/../models/User.php';

class UsersService
{
    // Atributos
    private static $instance;
    private $db;

    // Constructor privado: recibe la conexión PDO
    private function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Singleton: obtiene una única instancia del servicio
    public static function getInstance(PDO $db): UsersService
    {
        if (self::$instance === null) {
            self::$instance = new self($db);
        }

        return self::$instance;
    }

    // Buscar un usuario y recuperar sus roles
    public function findUserByUsername($username)
    {
        // Primera consulta: buscar al usuario
        $sql = "SELECT * FROM usuarios
                WHERE username = :username
                AND is_deleted = false";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':username', $username, PDO::PARAM_STR);

        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si no encontramos al usuario, devolvemos null
        if (!$row) {
            return null;
        }

        // Segunda consulta: buscar los roles del usuario
        $sqlRoles = "SELECT roles FROM user_roles
                     WHERE user_id = :user_id";

        $stmtRoles = $this->db->prepare($sqlRoles);

        $stmtRoles->bindValue(':user_id', $row['id'], PDO::PARAM_INT);

        $stmtRoles->execute();

        // Crear un array vacío para guardar los roles
        $roles = [];

        // Recorrer los resultados y añadir cada rol al array
        while ($rowRol = $stmtRoles->fetch(PDO::FETCH_ASSOC)) {
            $roles[] = $rowRol['roles'];
        }

        // Crear el objeto User con sus datos y roles
        $user = new User(
            $row['id'],
            $row['username'],
            $row['password'],
            $row['nombre'],
            $row['apellidos'],
            $row['email'],
            $row['created_at'],
            $row['updated_at'],
            $row['is_deleted'],
            $roles
        );

        return $user;
    }

    // Autenticar al usuario
    public function authenticate($username, $password): User
    {
        // Buscar al usuario por su nombre
        $user = $this->findUserByUsername($username);

        // Comprobar si existe el usuario
        if ($user === null) {
            throw new Exception('Usuario o contraseña incorrectos.');
        }

        // Comprobar la contraseña con el hash almacenado
        if (!password_verify($password, $user->password)) {
            throw new Exception('Usuario o contraseña incorrectos.');
        }

        // Si todo es correcto, devolver el usuario autenticado
        return $user;
    }
}