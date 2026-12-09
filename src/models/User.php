<?php

namespace models;

class User
{
    private $id;
    private $username;
    private $password;
    private $nombre;
    private $apellidos;
    private $email;
    private $createdAt;
    private $updatedAt;
    private $isDeleted;
    private $roles;

    public function __construct(
        $id = null,
        $username = null,
        $password = null,
        $nombre = null,
        $apellidos = null,
        $email = null,
        $createdAt = null,
        $updatedAt = null,
        $isDeleted = null,
        $roles = []
    )
    {
        $this->id = $id;
        $this->username = $username;
        $this->password = $password;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
        $this->isDeleted = $isDeleted;
        $this->roles = $roles;
    }

    // Magic method for get and set
    public function __get($name)
    {
        return $this->$name;
    }

    public function __set($name, $value)
    {
        $this->$name = $value;
    }
}
