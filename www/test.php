<?php

require_once __DIR__ . '/service_backend/Database/config.php';
require_once __DIR__ . '/service_backend/Controller/crud.php';
require_once __DIR__ . '/service_backend/models/User_r.php';

$Conn = new DatabaseConnection();
$db = $Conn->getConnection();

try {
    $correo = "prueba@example.com";
    $passwordHash = password_hash("12345678", PASSWORD_DEFAULT); // hash de la contraseña
    $rol = "admin";

    $user = new Userr($correo, $passwordHash, $rol);

    $crud_users = new Crud($db);
    $id = $crud_users->Create_User($user);

    if ($id) {
        echo "✅ Usuario creado correctamente con ID: " . $id;
    } else {
        echo "❌ Error al crear el usuario";
    }

} catch (PDOException $e) {
    echo "⚠️ Error PDO: " . $e->getMessage();
} catch (Exception $e) {
    echo "⚠️ Excepción general: " . $e->getMessage();
}
