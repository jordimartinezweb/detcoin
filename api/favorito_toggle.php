<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Solo permitimos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

// Debe estar autenticado
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'No autenticado']);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

$usuario_id = (int) $_SESSION['usuario_id'];

// Datos recibidos del frontend
$api_id  = isset($_POST['api_id']) ? trim($_POST['api_id']) : '';
$nombre  = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$simbolo = isset($_POST['simbolo']) ? trim($_POST['simbolo']) : '';

if ($api_id === '' || $nombre === '' || $simbolo === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Datos incompletos']);
    exit;
}

// 1) Buscar o crear la cripto en la tabla criptomonedas
$cripto_id = null;

$stmt1 = $conexion->prepare("SELECT id FROM criptomonedas WHERE api_id = ? LIMIT 1");
$stmt1->bind_param("s", $api_id);
$stmt1->execute();
$res1 = $stmt1->get_result();

if ($fila = $res1->fetch_assoc()) {
    $cripto_id = (int) $fila['id'];
} else {
    $stmt2 = $conexion->prepare("INSERT INTO criptomonedas (api_id, nombre, simbolo) VALUES (?, ?, ?)");
    $stmt2->bind_param("sss", $api_id, $nombre, $simbolo);

    if (!$stmt2->execute()) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Error insertando criptomoneda']);
        exit;
    }

    $cripto_id = (int) $stmt2->insert_id;
}

// 2) Comprobar si ya existe en favoritos
$stmt3 = $conexion->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND cripto_id = ? LIMIT 1");
$stmt3->bind_param("ii", $usuario_id, $cripto_id);
$stmt3->execute();
$res3 = $stmt3->get_result();

if ($fila = $res3->fetch_assoc()) {
    // Existe -> eliminar
    $fav_id = (int) $fila['id'];
    $stmt4 = $conexion->prepare("DELETE FROM favoritos WHERE id = ?");
    $stmt4->bind_param("i", $fav_id);

    if (!$stmt4->execute()) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Error eliminando favorito']);
        exit;
    }

    echo json_encode(['ok' => true, 'action' => 'removed']);
    exit;
} else {
    // No existe -> insertar
    $stmt5 = $conexion->prepare("INSERT INTO favoritos (usuario_id, cripto_id) VALUES (?, ?)");
    $stmt5->bind_param("ii", $usuario_id, $cripto_id);

    if (!$stmt5->execute()) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Error insertando favorito']);
        exit;
    }

    echo json_encode(['ok' => true, 'action' => 'added']);
    exit;
}
