<?php

$host = "localhost";
$user = "root";
$password = "";

// ⚠️ IMPORTANTE: debe coincidir EXACTO con phpMyAdmin
$db = "sistema_control";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die(json_encode([
        "success" => false,
        "message" => "Error de conexión a BD"
    ]));
}

// 🔥 IMPORTANTE PARA ACENTOS Y TEXTO
$conn->set_charset("utf8mb4");

?>