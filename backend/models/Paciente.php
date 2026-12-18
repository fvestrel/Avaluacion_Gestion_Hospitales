<?php
// MODELO: se encarga de las consultas a la tabla Pacientes
class Paciente {

    private $con;

    public function __construct() {
        $this->con = Conexion::conectar();
    }

    public function listar() {
        $sql = "SELECT * FROM Pacientes ORDER BY apellido";
        return $this->con->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM Pacientes WHERE paciente_id = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertar($nombre, $apellido, $fecha_nacimiento, $telefono) {
        $sql = "INSERT INTO Pacientes (nombre, apellido, fecha_nacimiento, telefono) VALUES (?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $fecha_nacimiento, $telefono]);
    }

    public function actualizar($id, $nombre, $apellido, $fecha_nacimiento, $telefono) {
        $sql = "UPDATE Pacientes SET nombre = ?, apellido = ?, fecha_nacimiento = ?, telefono = ? WHERE paciente_id = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $fecha_nacimiento, $telefono, $id]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM Pacientes WHERE paciente_id = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
