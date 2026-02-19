<?php
require_once 'config.php';

// Crear conexión con MySQL
$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Comprobar si hay error en la conexión
if ($conexion->connect_error) {
    http_response_code(500);
    die('Error de conexión con la base de datos');
}

// Establecer la codificación de caracteres
$conexion->set_charset('utf8mb4');
