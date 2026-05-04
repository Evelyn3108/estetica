<?php

require_once 'config/database.php';

$database = new Database();
$conn = $database->conectar();

if ($conn) {
    echo "Conexión exitosa a la base de datos.";
} else {
    echo "Error al conectar a la base de datos.";
}