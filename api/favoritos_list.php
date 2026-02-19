<?php
header('Content-Type: application/json; charset=utf-8');

// Iniciamos sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si el usuario no está autenticado, devolvemos lista vacía
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode([
        'ok' => true,
        'ids' => []
    ]);
    exit;
}

// Conexión a base de datos
require_once __DIR__ . '/../includes/db.php';

$usuario_id = (int) $_SESSION['usuario_id'];

// Obtenemos los api_id de las criptomonedas favoritas del usuario
$sql = "
    SELECT c.api_id
    FROM favoritos f
    INNER JOIN criptomonedas c ON c.id = f.cripto_id
    WHERE f.usuario_id = ?
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();

$ids = [];
while ($fila = $resultado->fetch_assoc()) {
    $ids[] = $fila['api_id'];
}

// Respuesta JSON
echo json_encode([
    'ok' => true,
    'ids' => $ids
]);
