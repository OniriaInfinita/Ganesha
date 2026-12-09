<?php

namespace services;

use models\Producto;
use PDO;
use Ramsey\Uuid\Uuid;

require_once __DIR__ . '/../models/Producto.php';

class ProductosService
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }
}
