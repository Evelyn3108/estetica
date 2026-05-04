<?php
require_once "config/database.php";
require_once "models/Turno.php";

$db = new Database();
$conn = $db->conectar();

$turno = new Turno($conn);

// Datos de prueba
$turno->nombre_cliente = "Eve";
$turno->id_servicio = 1;
$turno->fecha = "2026-05-10";
$turno->hora = "10:00:00";

if($turno->crear()){
    echo "Turno guardado correctamente 🎉";
} else {
    echo "Error al guardar";
}
?>