<?php
header("Content-Type: application/json");

include 'db.php';

// 📥 recibir datos
$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// ❌ validar vacío
if ($usuario == "" || $password == "") {
    echo json_encode([
        "success" => false,
        "message" => "Datos vacíos"
    ]);
    exit;
}

// 🔍 buscar usuario (robusto contra espacios y mayúsculas)
$sql = "SELECT id, nombre, usuario, rol 
        FROM usuarios 
        WHERE TRIM(usuario) = TRIM(?) 
        AND TRIM(password) = TRIM(?) 
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $password);
$stmt->execute();

$result = $stmt->get_result();

// ❌ no encontrado
if ($result->num_rows == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Usuario o contraseña incorrectos"
    ]);
    exit;
}

// ✅ encontrado
$user = $result->fetch_assoc();

echo json_encode([
    "success" => true,
    "id" => $user["id"],
    "nombre" => $user["nombre"],
    "usuario" => $user["usuario"],
    "rol" => $user["rol"]
]);

$conn->close();
?>