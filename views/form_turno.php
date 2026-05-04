<?php
require_once "../config/database.php";

$db = new Database();
$conn = $db->conectar();

// Traer servicios
$query = "SELECT * FROM servicios";
$stmt = $conn->prepare($query);
$stmt->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sacar Turno</title>
</head>
<body>

<h2>Sacar turno</h2>

<form action="../controllers/guardar_turno.php" method="POST">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Servicio:</label><br>
    <select name="servicio" required>
        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
            <option value="<?php echo $row['id_servicio']; ?>">
                <?php echo $row['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Fecha:</label><br>
    <input type="date" name="fecha" required><br><br>

    <label>Hora:</label><br>
    <input type="time" name="hora" required><br><br>

    <button type="submit">Reservar</button>

</form>

</body>
</html>