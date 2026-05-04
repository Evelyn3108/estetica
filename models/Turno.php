<?php
class Turno {
    private $conn;
    private $table = "turnos";

    public $id_turno;
    public $nombre_cliente;
    public $id_servicio;
    public $fecha;
    public $hora;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear turno
    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  (nombre_cliente, id_servicio, fecha, hora) 
                  VALUES (:nombre, :servicio, :fecha, :hora)";

        $stmt = $this->conn->prepare($query);

        // Vincular valores
        $stmt->bindParam(":nombre", $this->nombre_cliente);
        $stmt->bindParam(":servicio", $this->id_servicio);
        $stmt->bindParam(":fecha", $this->fecha);
        $stmt->bindParam(":hora", $this->hora);

        return $stmt->execute();
    }

    public function existeTurno() {
    $query = "SELECT * FROM " . $this->table . " 
              WHERE fecha = :fecha AND hora = :hora";

        $stmt = $this->conn->prepare($query);

     $stmt->bindParam(":fecha", $this->fecha);
     $stmt->bindParam(":hora", $this->hora);

     $stmt->execute();

     return $stmt->rowCount() > 0;
          }
}
?>