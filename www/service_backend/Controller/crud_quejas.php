<?php

require_once __DIR__ . '/../models/Quejas.php';
require_once __DIR__ . '/../Database/config.php';

class QuejaDAO
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function Create_Queja(Queja $queja)
    {
        try {
            $sql = "INSERT INTO quejas (tipo, asunto, estado, fecha_creacion, id_usuario) 
                    VALUES (:tipo, :asunto, :estado, :fecha_creacion, :id_usuario)";
            $stmt = $this->conn->prepare($sql);

            $tipo = $queja->getTipo();
            $asunto = $queja->getAsunto();
            $estado = $queja->getEstado();
            $fecha = $queja->getFechaCreacion();
            $id_usuario = $queja->getIdUsuario();

            $stmt->bindParam(':tipo', $tipo);
            $stmt->bindParam(':asunto', $asunto);
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':fecha_creacion', $fecha);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;

        } catch (PDOException $e) {
            echo "Error en Create_Queja: " . $e->getMessage();
            return false;
        }
    }

    public function GetAll_Quejas()
    {
        try {
            $sql = "SELECT q.*, u.correo AS usuario 
                    FROM quejas q 
                    JOIN usuarios u ON q.id_usuario = u.id_usuario";
            $stmt = $this->conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error en GetAll_Quejas: " . $e->getMessage();
            return [];
        }
    }

    public function Get_Queja_By_Id($id)
    {
        try {
            $sql = "SELECT q.*, u.correo AS usuario 
                    FROM quejas q 
                    JOIN usuarios u ON q.id_usuario = u.id_usuario
                    WHERE id_queja = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            echo "Error en Get_Queja_By_Id: " . $e->getMessage();
            return null;
        }
    }

    public function Update_Queja(Queja $queja)
    {
        try {
            $sql = "UPDATE quejas 
                    SET tipo = :tipo, asunto = :asunto, estado = :estado, 
                        fecha_creacion = :fecha, id_usuario = :id_usuario
                    WHERE id_queja = :id";
            $stmt = $this->conn->prepare($sql);

            $id = $queja->getId();
            $tipo = $queja->getTipo();
            $asunto = $queja->getAsunto();
            $estado = $queja->getEstado();
            $fecha = $queja->getFechaCreacion();
            $id_usuario = $queja->getIdUsuario();

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':tipo', $tipo);
            $stmt->bindParam(':asunto', $asunto);
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':fecha', $fecha);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error en Update_Queja: " . $e->getMessage();
            return false;
        }
    }

    public function Delete_Queja($id)
    {
        try {
            $sql = "DELETE FROM quejas WHERE id_queja = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error en Delete_Queja: " . $e->getMessage();
            return false;
        }
    }

    // ✅ JOIN (traer quejas con info del usuario)
    public function Join_Tables(): array|false
    {
        try {
            $sql = "SELECT q.id_queja, q.tipo, q.asunto, q.estado, q.fecha_creacion, u.correo AS usuario
                    FROM quejas q
                    JOIN usuarios u ON u.id_usuario = q.id_usuario";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error en Join_Tables: " . $e->getMessage();
            return false;
        }
    }
}
