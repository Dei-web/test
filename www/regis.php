
<?php
require_once __DIR__ . '/service_backend/Database/doven.php';
require_once __DIR__ . '/service_backend/Database/config.php';
require_once __DIR__ . '/service_backend/Controller/crud.php';
require_once __DIR__ . '/service_backend/models/Users.php';

// Crear conexión
$Conn = new DatabaseConnection();
$db = $Conn->getConnection();
$crud_users = new Crud($db);

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo   = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;
    $rol      = $_POST['rol'] ?? 'usuario';

    if ($correo && $password) {
        // Hashear contraseña
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Crear objeto usuario
        $user = new User($correo, $passwordHash, $rol);

        // Insertar en DB
        $id = $crud_users->Create_User($user);

        if ($id) {
            $message = "✅ Usuario creado con ID: " . $id;
        } else {
            $message = "❌ Error al crear el usuario";
        }
    } else {
        $message = "⚠️ Debes llenar todos los campos";
    }
}
?>
