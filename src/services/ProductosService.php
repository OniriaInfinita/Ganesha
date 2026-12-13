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

    public function findAllWithCategoryName($searchTerm = null)
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON p.categoria_id = c.id";

        $parametros = [];

        if ($searchTerm !== null && $searchTerm !== '') {
            $sql .= " WHERE p.marca ILIKE :marca
                      OR p.modelo ILIKE :modelo";

            $parametros['marca'] = '%' . $searchTerm . '%';
            $parametros['modelo'] = '%' . $searchTerm . '%';
        }

        $sql .= " ORDER BY p.id ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametros);

        $productos = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $producto = new Producto(
                $row['id'],
                $row['uuid'],
                $row['descripcion'],
                $row['imagen'],
                $row['marca'],
                $row['modelo'],
                $row['precio'],
                $row['stock'],
                $row['created_at'],
                $row['updated_at'],
                $row['categoria_id'],
                $row['categoria_nombre'],
                $row['is_deleted']
            );

            $productos[] = $producto;
        }

        return $productos;
    }

    public function findById($id)
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE p.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $producto = new Producto(
            $row['id'],
            $row['uuid'],
            $row['descripcion'],
            $row['imagen'],
            $row['marca'],
            $row['modelo'],
            $row['precio'],
            $row['stock'],
            $row['created_at'],
            $row['updated_at'],
            $row['categoria_id'],
            $row['categoria_nombre'],
            $row['is_deleted']
        );

        return $producto;
    }

    public function save(Producto $producto)
    {
        $producto->uuid = Uuid::uuid4()->toString();

        if ($producto->imagen === null || $producto->imagen === '') {
            $producto->imagen = Producto::$IMAGEN_DEFAULT;
        }

        $producto->createdAt = date('Y-m-d H:i:s');
        $producto->updatedAt = $producto->createdAt;

        $sql = "INSERT INTO productos
                (uuid, descripcion, imagen, marca, modelo,
                 precio, stock, created_at, updated_at, categoria_id)
                VALUES
                (:uuid, :descripcion, :imagen, :marca, :modelo,
                 :precio, :stock, :created_at, :updated_at, :categoria_id)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':uuid', $producto->uuid, PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
        $stmt->bindValue(':imagen', $producto->imagen, PDO::PARAM_STR);
        $stmt->bindValue(':marca', $producto->marca, PDO::PARAM_STR);
        $stmt->bindValue(':modelo', $producto->modelo, PDO::PARAM_STR);
        $stmt->bindValue(':precio', (string) $producto->precio, PDO::PARAM_STR);
        $stmt->bindValue(':stock', $producto->stock, PDO::PARAM_INT);
        $stmt->bindValue(':created_at', $producto->createdAt, PDO::PARAM_STR);
        $stmt->bindValue(':updated_at', $producto->updatedAt, PDO::PARAM_STR);

        $stmt->bindValue(
            ':categoria_id',
            $producto->categoriaId,
            $producto->categoriaId === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        return $stmt->execute();
    }   

    public function update(Producto $producto)
    {
        $producto->updatedAt = date('Y-m-d H:i:s');

        $sql = "UPDATE productos
                SET marca = :marca,
                    modelo = :modelo,
                    descripcion = :descripcion,
                    imagen = :imagen,
                    precio = :precio,
                    stock = :stock,
                    categoria_id = :categoria_id,
                    updated_at = :updated_at
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql); 
        
        $stmt->bindValue(':marca', $producto->marca, PDO::PARAM_STR);
        $stmt->bindValue(':modelo', $producto->modelo, PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
        $stmt->bindValue(':imagen', $producto->imagen, PDO::PARAM_STR);
        $stmt->bindValue(':precio', (string) $producto->precio, PDO::PARAM_STR);
        $stmt->bindValue(':stock', $producto->stock, PDO::PARAM_INT);

        $stmt->bindValue(
            ':categoria_id',
            $producto->categoriaId,
            $producto->categoriaId === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        $stmt->bindValue(':updated_at', $producto->updatedAt, PDO::PARAM_STR);
        $stmt->bindValue(':id', $producto->id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function deleteById($id)
    {
        $sql = "DELETE FROM productos
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
    
}
