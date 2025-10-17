<?php
include "../../CONEXION/CONEXION.PHP";

$id = intval($_POST['id']);
$sql = "DELETE FROM automoviles WHERE id=$id";

if ($conexion->query($sql)) {
    echo "🗑️ Registro eliminado correctamente";
} else {
    echo "❌ Error al eliminar: " . $conexion->error;
}


//RECORDATORIO JS 'PARA SweetAlert LINK:https://sweetalert2.github.io/