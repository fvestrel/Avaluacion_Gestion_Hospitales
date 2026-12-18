<?php
// MODELO: se encarga de las consultas a la tabla Citas
class Cita {
    private $con;

    public function __construct() {
        $this->con = Conexion::conectar();
    }

    public function listar() {
        $sql = "SELECT c.*, p.nombre AS pac_nombre, p.apellido AS pac_apellido,
                       d.nombre AS doc_nombre, d.apellido AS doc_apellido, d.especialidad
                FROM Citas c
                INNER JOIN Pacientes p ON c.paciente_id = p.paciente_id
                INNER JOIN Doctores d ON c.doctor_id = d.doctor_id
                ORDER BY c.fecha, c.hora";
        return $this->con->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM Citas WHERE cita_id = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Revisa si el doctor ya tiene una cita a esa fecha y hora
    public function doctorOcupado($doctor_id, $fecha, $hora, $cita_id = 0) {
        $sql = "SELECT COUNT(*) FROM Citas WHERE doctor_id = ? AND fecha = ? AND hora = ? AND cita_id <> ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$doctor_id, $fecha, $hora, $cita_id]);
        return $stmt->fetchColumn() > 0;
    }

    // Revisa si el paciente ya tiene una cita a esa fecha y hora (con cualquier doctor)
    public function pacienteOcupado($paciente_id, $fecha, $hora, $cita_id = 0) {
        $sql = "SELECT COUNT(*) FROM Citas WHERE paciente_id = ? AND fecha = ? AND hora = ? AND cita_id <> ?";
        $stmt = $this->con->prepare($sql);
        $stmt->execute([$paciente_id, $fecha, $hora, $cita_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function insertar($paciente_id, $doctor_id, $fecha, $hora, $motivo) {
        $sql = "INSERT INTO Citas (paciente_id, doctor_id, fecha, hora, motivo) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$paciente_id, $doctor_id, $fecha, $hora, $motivo]);
    }

    public function actualizar($id, $paciente_id, $doctor_id, $fecha, $hora, $motivo) {
        $sql = "UPDATE Citas SET paciente_id = ?, doctor_id = ?, fecha = ?, hora = ?, motivo = ? WHERE cita_id = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$paciente_id, $doctor_id, $fecha, $hora, $motivo, $id]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM Citas WHERE cita_id = ?";
        $stmt = $this->con->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
