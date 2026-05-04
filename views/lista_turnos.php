<?php
require_once "../config/database.php";

$db = new Database();
$conn = $db->conectar();

// Traer turnos + nombre del servicio
$query = "SELECT t.*, s.nombre as servicio 
          FROM turnos t
          JOIN servicios s ON t.id_servicio = s.id_servicio
          ORDER BY fecha, hora";

$stmt = $conn->prepare($query);
$stmt->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Turnos</title>
</head>
<body>

<h2>Turnos registrados</h2>

<table border="1">
    <tr>
        <th>Cliente</th>
        <th>Servicio</th>
        <th>Fecha</th>
        <th>Hora</th>
        <th>Acciones</th> <!-- 👈 importante -->
    </tr>

    <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?php echo $row['nombre_cliente']; ?></td>
            <td><?php echo $row['servicio']; ?></td>
            <td><?php echo $row['fecha']; ?></td>
            <td><?php echo $row['hora']; ?></td>
            <td>
                <a href="../controllers/eliminar_turno.php?id=<?php echo $row['id_turno']; ?>" 
                   onclick="return confirm('¿Seguro que querés eliminar este turno?')">
                   Eliminar
                </a>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>