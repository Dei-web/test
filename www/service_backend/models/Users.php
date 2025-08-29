<?php

class User
{
    private $id_usuario;
    private $correo;
    private $password;
    private $rol;

    public function __construct($id_usuario = '', $correo = '', $password = '', $rol = '')
    {
        $this->id_usuario = $id_usuario;
        $this->correo = $correo;
        $this->password = $password;
        $this->rol = $rol;
    }

    public function getId()
    {
        return $this->id_usuario;
    }

    public function getCorreo()
    {
        return $this->correo;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function getRol()
    {
        return $this->rol;
    }

    public function setCorreo($correo)
    {
        $this->correo = $correo;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function setRol($rol)
    {
        $this->rol = $rol;
    }
}
