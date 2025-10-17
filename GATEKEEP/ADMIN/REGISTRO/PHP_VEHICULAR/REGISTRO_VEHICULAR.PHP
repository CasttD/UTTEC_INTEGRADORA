<?php
// Encabezado para respuesta JSON
header("Content-Type: application/json; charset=UTF-8");

// Conexión a la base de datos
include('../../CONEXION/CONEXION.PHP');

// Verificar conexión
if ($conexion->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Error de conexión: ' . $conexion->connect_error]);
    exit;
}

// Configurar charset
$conexion->set_charset("utf8mb4");

// Recibir datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$apellido_paterno = trim($_POST['apellido_paterno'] ?? '');
$apellido_materno = trim($_POST['apellido_materno'] ?? '');
$genero = trim($_POST['genero'] ?? '');
$fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$matricula_alumno = trim($_POST['matricula_alumno'] ?? '');
$vin = trim($_POST['vin'] ?? '');
$modelo = trim($_POST['modelo'] ?? '');
$anio = trim($_POST['anio'] ?? '');
$color = trim($_POST['color'] ?? '');
$numero_placas = trim($_POST['numero_placas'] ?? '');
$carroceria = trim($_POST['carroceria'] ?? '');

// Validar campos obligatorios
if (
    !$nombre || !$apellido_paterno || !$apellido_materno || !$genero || !$fecha_nacimiento ||
    !$telefono || !$matricula_alumno || !$vin || !$modelo || !$anio || !$color || !$numero_placas || !$carroceria
) {
    echo json_encode(['status' => 'error', 'message' => 'Faltan campos obligatorios']);
    exit;
}

// Validar que $anio sea numérico
if (!is_numeric($anio)) {
    echo json_encode(['status' => 'error', 'message' => 'El campo "año" debe ser numérico']);
    exit;
}

// Verificar duplicados (vin, matricula_alumno, numero_placas)
$campos_validos = ['vin', 'matricula_alumno', 'numero_placas'];
foreach ($campos_validos as $campo) {
    $valor = $$campo; // variable variable
    $stmt = $conexion->prepare("SELECT COUNT(*) FROM automoviles WHERE $campo = ?");
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Error en la consulta: ' . $conexion->error]);
        exit;
    }
    $stmt->bind_param("s", $valor);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => "El valor de '$campo' ya está registrado en el sistema."
        ]);
        exit;
    }
}

// Preparar inserción
$stmt = $conexion->prepare("
    INSERT INTO automoviles 
    (nombre, apellido_paterno, apellido_materno, genero, fecha_nacimiento, telefono, matricula_alumno, vin, modelo, anio, color, numero_placas, carroceria)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Error al preparar la consulta: ' . $conexion->error]);
    exit;
}

// Vincular parámetros
$stmt->bind_param(
    "ssssssssissss",
    $nombre,
    $apellido_paterno,
    $apellido_materno,
    $genero,
    $fecha_nacimiento,
    $telefono,
    $matricula_alumno,
    $vin,
    $modelo,
    $anio,
    $color,
    $numero_placas,
    $carroceria
);

// Ejecutar
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => '✅ Registro guardado correctamente']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al guardar: ' . $stmt->error]);
}

// Cerrar conexiones
$stmt->close();
$conexion->close();
