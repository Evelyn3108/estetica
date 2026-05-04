<?php
require_once "../config/database.php";
require_once "../models/Turno.php";

$db = new Database();
$conn = $db->conectar();

$turno = new Turno($conn);

// Recibir datos del formulario
$turno->nombre_cliente = $_POST['nombre'];
$turno->id_servicio = $_POST['servicio'];
$turno->fecha = $_POST['fecha'];
$turno->hora = $_POST['hora'];

if($turno->existeTurno()){
    echo "Ya hay un turno en ese horario ❌";
} else {
    if($turno->crear()){
        echo "Turno reservado correctamente 🎉";
    } else {
        echo "Error al reservar turno";
    }
}
?>