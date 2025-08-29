<?php

require_once __DIR__ . '/../models/Users.php';
require_once __DIR__ . '/../models/User_r.php';
require_once __DIR__ . '/../Database/config.php'; // tu conexión PDO

class Crud
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function Create_User(Userr $user)
    {
        try {
            $correo   = $user->getCorreo();
            $password = $user->getPassword();
            $rol      = $user->getRol();

            $sql = "INSERT INTO usuarios (correo, contrasena, rol) 
                VALUES (:correo, :contrasena, :rol)";
            $stmt = $this->conn->prepare($sql);

            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
            $stmt->bindParam(':contrasena', $password, PDO::PARAM_STR);
            $stmt->bindParam(':rol', $rol, PDO::PARAM_STR);

            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;

        } catch (PDOException $e) {
            error_log("Error en Create_User: " . $e->getMessage());
            return false;
        }
    }

    public function GetAll_Users()
    {
        try {
            $sql = "SELECT * FROM usuarios";
            $stmt = $this->conn->query($sql);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (PDOException $e) {
            echo "Error en GetAll_Users: " . $e->getMessage();
            return [];
        }
    }

    public function Get_User_By_Id($id)
    {
        try {
            $sql = "SELECT * FROM usuarios WHERE id_usuario = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ?: null;
        } catch (PDOException $e) {
            echo "Error en Get_User_By_Id: " . $e->getMessage();
            return null;
        }
    }

    public function Update_User(User $user)
    {
        try {
            $sql = "UPDATE usuarios 
                    SET correo = :correo, contrasena = :contrasena, rol = :rol
                    WHERE id_usuario = :id";
            $stmt = $this->conn->prepare($sql);

            $id = $user->getId();
            $correo = $user->getCorreo();
            $password = $user->getPassword();
            $rol = $user->getRol();

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':contrasena', $password);
            $stmt->bindParam(':rol', $rol);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error en Update_User: " . $e->getMessage();
            return false;
        }
    }

    public function Delete_User($id)
    {
        try {
            $sql = "DELETE FROM usuarios WHERE id_usuario = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error en Delete_User: " . $e->getMessage();
            return false;
        }
    }
}
