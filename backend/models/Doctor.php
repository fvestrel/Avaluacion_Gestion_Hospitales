<?php
// MODELO: se encarga de las consultas a la tabla Doctores
class Doctor {

    private $con;

    public function __construct() {
        $this->con = Conexion::conectar();
    }

    public function listar() {
        $sql = "SELECT * FROM Doctores ORDER BY apellido";
        return $this->con->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM Doctores WHERE doctor_id = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertar($nombre, $apellido, $especialidad, $telefono) {
        $sql = "INSERT INTO Doctores (nombre, apellido, especialidad, telefono) VALUES (?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $especialidad, $telefono]);
    }

    public function actualizar($id, $nombre, $apellido, $especialidad, $telefono) {
        $sql = "UPDATE Doctores SET nombre = ?, apellido = ?, especialidad = ?, telefono = ? WHERE doctor_id = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$nombre, $apellido, $especialidad, $telefono, $id]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM Doctores WHERE doctor_id = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
