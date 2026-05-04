<?php
require_once "../config/database.php";

$db = new Database();
$conn = $db->conectar();

$id = $_GET['id'];

$query = "DELETE FROM turnos WHERE id_turno = :id";

$stmt = $conn->prepare($query);
$stmt->bindParam(":id", $id);

if($stmt->execute()){
    header("Location: ../views/lista_turnos.php");
} else {
    echo "Error al eliminar";
}
?>