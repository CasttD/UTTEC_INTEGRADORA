<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gatekeep";

$conexion = new mysqli($servername, $username, $password, $dbname);

if ($conexion->connect_error) {
    echo json_encode(["status" => "error", "message" => "Error de conexión: " . $conexion->connect_error]);
    exit;
}

$conexion->set_charset("utf8");
