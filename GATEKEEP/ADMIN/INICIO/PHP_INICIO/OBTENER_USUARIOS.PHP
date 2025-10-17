<?php
include "../../CONEXION/CONEXION.PHP";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conexion->query("SELECT * FROM automoviles WHERE id = $id");
    echo json_encode($res->fetch_assoc());
    exit;
}

// Mostrar resumen para la tabla principal
$res = $conexion->query("SELECT id, nombre, apellido_paterno, matricula_alumno, modelo, color FROM automoviles");
$autos = [];

while ($fila = $res->fetch_assoc()) {
    $autos[] = $fila;
}

echo json_encode($autos);
