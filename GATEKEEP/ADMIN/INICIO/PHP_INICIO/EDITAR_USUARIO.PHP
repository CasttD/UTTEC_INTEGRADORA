<?php
include "../../CONEXION/CONEXION.PHP";

// Verificar conexión
if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

// Recibir datos del formulario
$id = intval($_POST['id'] ?? 0);
$nombre = $conexion->real_escape_string($_POST['nombre'] ?? '');
$apellido_paterno = $conexion->real_escape_string($_POST['apellido_paterno'] ?? '');
$apellido_materno = $conexion->real_escape_string($_POST['apellido_materno'] ?? '');
$genero = $conexion->real_escape_string($_POST['genero'] ?? '');
$fecha_nacimiento = $conexion->real_escape_string($_POST['fecha_nacimiento'] ?? '');
$telefono = $conexion->real_escape_string($_POST['telefono'] ?? '');
$matricula = $conexion->real_escape_string($_POST['matricula_alumno'] ?? '');
$vin = $conexion->real_escape_string($_POST['vin'] ?? '');
$modelo = $conexion->real_escape_string($_POST['modelo'] ?? '');
$anio = intval($_POST['anio'] ?? 0);
$color = $conexion->real_escape_string($_POST['color'] ?? '');
$numero_placas = $conexion->real_escape_string($_POST['numero_placas'] ?? '');
$carroceria = $conexion->real_escape_string($_POST['carroceria'] ?? '');

// Validar ID
if ($id <= 0) {
    echo "❌ ID no válido.";
    exit;
}

// Actualizar datos (sin tocar fecha_registro)
$sql = "
    UPDATE automoviles 
    SET 
        nombre='$nombre',
        apellido_paterno='$apellido_paterno',
        apellido_materno='$apellido_materno',
        genero='$genero',
        fecha_nacimiento='$fecha_nacimiento',
        telefono='$telefono',
        matricula_alumno='$matricula',
        vin='$vin',
        modelo='$modelo',
        anio=$anio,
        color='$color',
        numero_placas='$numero_placas',
        carroceria='$carroceria',
        ultima_actualizacion = CURRENT_TIMESTAMP
    WHERE id=$id
";

if ($conexion->query($sql)) {
    echo "✅ Datos actualizados correctamente.";
} else {
    echo "❌ Error al actualizar: " . $conexion->error;
}
