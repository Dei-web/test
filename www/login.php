
<?php
require_once __DIR__ . '/service_backend/Database/doven.php';
require_once __DIR__ . '/service_backend/Database/config.php';
require_once __DIR__ . '/service_backend/Controller/crud.php';
require_once __DIR__ . '/service_backend/models/Users.php';

session_start();

// Conexión
$Conn = new DatabaseConnection();
$db = $Conn->getConnection();
$crud = new Crud($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo   = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    if (!$correo || !$password) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Faltan campos"]);
        exit;
    }

    // Buscar usuario por correo
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE correo = :correo LIMIT 1");
    $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['contrasena'])) {
        // Guardar sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['correo'] = $user['correo'];
        $_SESSION['rol'] = $user['rol'];

        echo json_encode([
            "success" => true,
            "message" => "Login exitoso",
            "rol" => $user['rol']
        ]);
    } else {
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "message" => "Credenciales incorrectas"
        ]);
    }
}
