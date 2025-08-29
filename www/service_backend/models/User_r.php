
<?php

class Userr
{
    private $correo;
    private $password;
    private $rol;

    public function __construct($correo = '', $password = '', $rol = '')
    {
        $this->correo = $correo;
        $this->password = $password;
        $this->rol = $rol;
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
